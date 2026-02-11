<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Preview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('jquery.js') }}"></script>
    <script src="{{ asset('turn.js') }}"></script>
</head>

<body class="grid place-content-center w-screen h-screen overflow-hidden bg-pink-100 font-poppins">

    <div id="flipbook" class="flipbook"></div>

    <script>
        const data = {
            page_width: {{ $flipbook->page_width }},
            page_height: {{ $flipbook->page_height }},
            pages: @json($flipbook->pages)
        };

        const flipbook = document.getElementById('flipbook');
        flipbook.style.width = data.page_width * 2 + 'px';
        flipbook.style.height = data.page_height + 'px';

        const total_pages = data.pages.length;

        /* ===== COVER ===== */
        flipbook.innerHTML += `
        <div class="hard flex flex-col items-center justify-center bg-pink-400 text-white font-bold">
          Untuk Mira Arlina
          <small class="italic font-light opacity-70 text-sm">~ Kumpulan Percakapan</small>
        </div>
        <div class="hard bg-pink-400"></div>
      `;

        /* ===== PAGES ===== */
        data.pages.forEach((page) => {
            flipbook.innerHTML += `
                <div
                    class="page bg-white relative overflow-hidden"
                    style="
                        width:${data.page_width}px;
                        height:${data.page_height}px;
                        background-image:${page.bg};
                        background-size:cover;
                    "
                >
                    ${page.html}
                </div>
                `;

        });

        if (total_pages % 2 !== 0) {
            flipbook.innerHTML += `
                <div
                    class="page bg-white"
                    style="
                        width:${data.page_width}px;
                        height:${data.page_height}px;
                    "
                ></div>
            `;
        }

        /* ===== BACK COVER ===== */
        flipbook.innerHTML += `
            <div class="hard bg-pink-400"></div>
            <div class="hard flex flex-col items-center justify-center bg-pink-400 text-white font-bold">
            Thank You
            <small class="italic font-light opacity-70 text-sm">Happy Valentine ❤️</small>
            </div>
        `;

        $('.flipbook').turn();
    </script>
</body>

</html>
