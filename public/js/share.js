/*
 * "Bagikan": draws the couple's progress as one story-sized picture and hands it to the phone's share sheet.
 * Everything is read at click time: the counts from the JSON the server put next to the button, the colours and
 * typefaces from the live theme, so the picture matches whatever the page looks like right now.
 */
{
    const W = 1080;
    const H = 1920;
    // Story interfaces lay the account row over the top of a picture and the reply box over the bottom.
    const TOP = 120;
    const BOTTOM = H - 250;
    const SIDE = 84;
    const INNER = W - SIDE * 2;
    const CENTRE = W / 2;
    const MAX_ROWS = 12;
    const APP_NAME = 'Daftar Seserahan';
    // The heart between the names in the sidebar, in its 16-unit box; the shape itself is 11 wide around (8, 8.75).
    const HEART = 'M8 14s-5.5-3.6-5.5-7.5A3 3 0 0 1 8 4.9a3 3 0 0 1 5.5 1.6C13.5 10.4 8 14 8 14z';

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
    const lerp = (from, to, t) => from + (to - from) * t;

    // Kept here and not on the button: the button is re-created by every in-place save, also in the middle of a render.
    let busy = false;

    document.documentElement.dataset.bagikan = '';

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-share]');

        if (button && !busy) {
            share(button);
        }
    });

    async function share(button) {
        const hadFocus = document.activeElement === button;
        busy = true;
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');

        try {
            await deliver(await picture(JSON.parse(document.querySelector('[data-share-data]').textContent)));
        } catch {
            // Drawing can fail on an old browser (no rounded rectangles on a canvas, for one); say so instead of doing nothing.
            toast('Gambar belum bisa dibuat di browser ini');
        } finally {
            busy = false;
            // A save may have swapped the list meanwhile, so the button on the page can be a new one.
            const current = document.querySelector('[data-share]');

            if (current) {
                current.disabled = false;
                current.removeAttribute('aria-busy');

                // A disabled button loses the keyboard focus; hand it back unless the person moved on to something else.
                if (hadFocus && document.activeElement === document.body) {
                    current.focus();
                }
            }
        }
    }

    async function deliver(file) {
        if (navigator.canShare?.({ files: [file] })) {
            try {
                await navigator.share({ files: [file], title: APP_NAME });

                return;
            } catch (error) {
                // Closing the share sheet is a choice, not a failure.
                if (error.name === 'AbortError') {
                    return;
                }
            }
        }

        const url = URL.createObjectURL(file);
        const link = document.createElement('a');
        link.href = url;
        link.download = file.name;
        link.click();
        // Safari starts reading the blob only after this task ends; revoking right away would cancel the download.
        setTimeout(() => URL.revokeObjectURL(url), 10000);
        toast('Gambar tersimpan di folder unduhan');
    }

    function fileName(groom, bride) {
        const first = (name) => name.trim().split(/\s+/)[0].normalize('NFD').toLowerCase().replace(/[^a-z0-9]/g, '');

        return ['seserahan', first(groom), first(bride)].filter(Boolean).join('-') + '.png';
    }

    async function picture({ groom, bride, checked, total, categories }) {
        const root = getComputedStyle(document.documentElement);
        const colour = (name) => root.getPropertyValue(name).trim();
        const body = getComputedStyle(document.body).fontFamily;
        const font = {
            figure: (size) => `800 ${size}px ${colour('--display')}`,
            names: (size) => `italic 600 ${size}px ${colour('--serif')}`,
            text: (size) => `600 ${size}px ${body}`,
        };

        const rows = categories.slice(0, MAX_ROWS);
        const more = categories.length - rows.length;
        const allDone = total > 0 && checked === total;
        const number = String(checked);
        const suffix = total > 0 && !allDone ? `dari ${total}` : '';
        const caption = total === 0
            ? 'Belum ada barang seserahan di daftar'
            : (allDone ? `Semua ${total} barang seserahan sudah siap` : 'barang seserahan sudah siap');
        const moreLine = more > 0 ? `dan ${more} kategori lainnya` : '';

        // The font files are split by script, so the browser needs the actual words to know which parts to fetch.
        const words = [groom, bride, number, suffix, caption, moreLine, APP_NAME, '…', ...rows.map((row) => `${row.name} ${row.done}/${row.total}`)].join(' ');
        // Without a connection the faces cannot load; a picture in the fallback face is still better than none.
        await Promise.allSettled(Object.values(font).map((face) => document.fonts.load(face(100), words)));

        const canvas = document.createElement('canvas');
        canvas.width = W;
        canvas.height = H;
        const ctx = canvas.getContext('2d');
        const width = (text) => ctx.measureText(text).width;

        const ellipsize = (text, max) => {
            if (width(text) <= max) {
                return text;
            }

            const letters = Array.from(text);
            let short;

            do {
                letters.pop();
                short = letters.join('').trimEnd() + '…';
            } while (letters.length > 1 && width(short) > max);

            return short;
        };

        const fill = (text, x, baseline, align, ink) => {
            ctx.textAlign = align;
            ctx.fillStyle = colour(ink);
            ctx.fillText(text, x, baseline);
        };

        const block = (x, y, w, h, radius, ink) => {
            ctx.beginPath();
            ctx.roundRect(x, y, w, h, radius);
            ctx.fillStyle = colour(ink);
            ctx.fill();
        };

        // Marks "everything bought" next to the count, so a full bar is not told apart by its colour alone.
        const tick = (cx, cy, r) => {
            ctx.beginPath();
            ctx.arc(cx, cy, r, 0, Math.PI * 2);
            ctx.fillStyle = colour('--bought');
            ctx.fill();
            ctx.beginPath();
            ctx.moveTo(cx - r * 0.44, cy + r * 0.04);
            ctx.lineTo(cx - r * 0.12, cy + r * 0.36);
            ctx.lineTo(cx + r * 0.46, cy - r * 0.3);
            ctx.lineWidth = r * 0.24;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = colour('--on-primary');
            ctx.stroke();
        };

        const heart = (cx, cy, size) => {
            ctx.save();
            ctx.translate(cx, cy);
            ctx.scale(size / 11, size / 11);
            ctx.translate(-8, -8.75);
            ctx.fillStyle = colour('--bought');
            ctx.fill(new Path2D(HEART));
            ctx.restore();
        };

        /* Measure first: the sizes depend on how many lists there are and how long the names run. */

        // 0 with three lists or fewer, 1 with a full dozen; type and spacing tighten along it.
        const density = clamp((rows.length - 3) / (MAX_ROWS - 3), 0, 1);

        let nameSize = Math.round(lerp(96, 72, density));
        const heartSize = nameSize * 0.56;
        ctx.font = font.names(nameSize);
        const nameGap = nameSize * 0.34;
        const sideBySide = width(groom) + width(bride) + heartSize + nameGap * 2 <= INNER;

        if (!sideBySide) {
            while (nameSize > 60 && Math.max(width(groom), width(bride)) > INNER) {
                nameSize -= 4;
                ctx.font = font.names(nameSize);
            }
        }

        const nameLine = nameSize * 1.12;
        const heartRow = heartSize + nameSize * 0.36;
        const namesHeight = sideBySide ? nameLine : nameLine * 2 + heartRow;

        // The figure scales as one piece, so it is measured once at 100px: digits, then "dari N" or the tick at 0.3 of that.
        ctx.font = font.figure(100);
        const digits = ctx.measureText(number);
        const capRatio = digits.actualBoundingBoxAscent / 100;
        ctx.font = font.figure(30);
        const tail = suffix ? 9 + width(suffix) : (allDone ? 9 + 30 : 0);
        const figureByWidth = INNER / (digits.width + tail) * 100;

        const captionSize = Math.round(lerp(50, 42, density));
        const footSize = 36;
        const pad = Math.round(lerp(52, 34, density));
        const gap = {
            names: lerp(76, 56, density),
            caption: lerp(36, 24, density),
            card: lerp(64, 40, density),
            foot: 36,
        };

        const rowText = (pitch) => clamp(Math.round(pitch * 0.34), 32, 44);
        const barHeight = (pitch) => clamp(Math.round(pitch * 0.12), 10, 16);
        const barGap = (pitch) => clamp(Math.round(pitch * 0.11), 8, 14);
        // A row is as tall as its letters: the bar sits close under its own name, clearly apart from the next one.
        const rowHeight = (pitch) => rowText(pitch) + barGap(pitch) + barHeight(pitch);
        const moreHeight = (pitch) => (more > 0 ? pitch * 0.5 + rowText(pitch) : 0);
        const cardHeight = (pitch) => (rows.length > 0
            ? pad * 2 + (rows.length - 1) * pitch + rowHeight(pitch) + moreHeight(pitch)
            : 0);

        const fixed = namesHeight + gap.names + gap.caption + captionSize * 1.2
            + (rows.length > 0 ? gap.card : 0) + gap.foot + footSize * 1.2;
        const figureByHeight = (pitch) => (BOTTOM - TOP - fixed - cardHeight(pitch)) / capRatio;

        // The figure is the one thing the picture is about: the rows give way before it gets small.
        const figureFloor = Math.min(lerp(340, 210, density), figureByWidth);
        let pitch = lerp(132, 80, density);
        while (pitch > 68 && figureByHeight(pitch) < figureFloor) {
            pitch -= 2;
        }

        const figureSize = Math.min(460, figureByWidth, figureByHeight(pitch));
        const figureHeight = figureSize * capRatio;

        // What is left over with few lists opens up the two main gaps a little, then sits above and below the whole group.
        const spare = BOTTOM - TOP - fixed - cardHeight(pitch) - figureHeight;
        const open = Math.min(spare * 0.12, 60);
        let y = TOP + (spare - open * 2) * 0.42;

        /* Draw, top to bottom. */

        ctx.fillStyle = colour('--ground');
        ctx.fillRect(0, 0, W, H);
        ctx.textBaseline = 'alphabetic';

        ctx.font = font.names(nameSize);

        if (sideBySide) {
            const left = CENTRE - (width(groom) + width(bride) + heartSize + nameGap * 2) / 2;
            const baseline = y + nameSize * 0.84;
            fill(groom, left, baseline, 'left', '--heading');
            heart(left + width(groom) + nameGap + heartSize / 2, baseline - nameSize * 0.27, heartSize);
            fill(bride, left + width(groom) + nameGap * 2 + heartSize, baseline, 'left', '--heading');
        } else {
            fill(ellipsize(groom, INNER), CENTRE, y + nameSize * 0.84, 'center', '--heading');
            heart(CENTRE, y + nameLine + heartRow / 2, heartSize);
            fill(ellipsize(bride, INNER), CENTRE, y + nameLine + heartRow + nameSize * 0.84, 'center', '--heading');
        }

        y += namesHeight + gap.names + open;

        const figureWidth = (digits.width + tail) * figureSize / 100;
        const figureLeft = CENTRE - figureWidth / 2;
        const figureBase = y + figureHeight;
        const afterDigits = figureLeft + (digits.width + 9) * figureSize / 100;
        ctx.font = font.figure(figureSize);
        fill(number, figureLeft, figureBase, 'left', '--heading');

        if (suffix) {
            ctx.font = font.figure(figureSize * 0.3);
            fill(suffix, afterDigits, figureBase, 'left', '--muted');
        } else if (allDone) {
            tick(afterDigits + figureSize * 0.15, figureBase - figureHeight / 2, figureSize * 0.15);
        }

        y = figureBase + gap.caption;

        let captionFit = captionSize;
        ctx.font = font.text(captionFit);

        while (captionFit > 34 && width(caption) > INNER) {
            captionFit -= 2;
            ctx.font = font.text(captionFit);
        }

        fill(caption, CENTRE, y + captionSize * 0.86, 'center', '--text');
        y += captionSize * 1.2 + gap.card + open;

        if (rows.length > 0) {
            const size = rowText(pitch);
            const bar = barHeight(pitch);
            const left = SIDE + 48;
            const right = W - SIDE - 48;
            const disc = size * 0.42;

            block(SIDE, y, INNER, cardHeight(pitch), 56, '--surface');
            ctx.font = font.text(size);

            rows.forEach((row, index) => {
                const top = y + pad + index * pitch;
                const baseline = top + size * 0.86;
                const count = `${row.done}/${row.total}`;
                const full = row.total > 0 && row.done === row.total;
                let room = right - left - width(count) - 28;

                fill(count, right, baseline, 'right', '--muted');

                if (full) {
                    tick(right - width(count) - 14 - disc, baseline - size * 0.36, disc);
                    room -= 14 + disc * 2;
                }

                fill(ellipsize(row.name, room), left, baseline, 'left', '--text');

                const barTop = top + size + barGap(pitch);
                block(left, barTop, right - left, bar, bar / 2, '--tint');

                if (row.done > 0) {
                    // Never narrower than the bar is tall: one bought item out of many still shows as a dot.
                    block(left, barTop, Math.max(bar, (right - left) * row.done / row.total), bar, bar / 2, '--bought');
                }
            });

            if (more > 0) {
                const top = y + pad + (rows.length - 1) * pitch + rowHeight(pitch) + pitch * 0.5;
                fill(moreLine, left, top + size * 0.86, 'left', '--muted');
            }
        }

        // The app's own mark, a tied hantaran box, next to its name; pinned to the bottom edge of the safe area.
        ctx.font = font.text(footSize);
        const box = 44;
        const footLeft = CENTRE - (box + 16 + width(APP_NAME)) / 2;
        const footBase = BOTTOM - 14;
        const boxTop = footBase - footSize * 0.36 - box / 2;
        block(footLeft, boxTop, box, box, 11, '--bought');
        ctx.fillStyle = colour('--ribbon');
        ctx.fillRect(footLeft + box / 2 - 2.5, boxTop, 5, box);
        ctx.fillRect(footLeft, boxTop + box * 0.32, box, 5);
        fill(APP_NAME, footLeft + box + 16, footBase, 'left', '--muted');

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));

        return new File([blob], fileName(groom, bride), { type: 'image/png' });
    }
}
