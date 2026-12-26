{{--
    Popup sapaan di tengah bawah homepage — selalu muncul sampai tombol close-nya diklik,
    setelah itu tidak muncul lagi di tab yang sama.
    CSS & JS-nya sengaja di sini: nocturne.css disimpan browser sampai 7 hari.
--}}
<div class="hello-pop d-none" id="hello-pop" role="status">
    <p class="mb-0" id="hello-pop-text">feel free to react, comment, messaging me! youre fully anonymous here (～￣▽￣)～</p>
    <button type="button" class="btn-close" aria-label="Close"></button>
</div>

@push('styles')
<style>
    .hello-pop {
        position: fixed;
        inset: auto 1rem 1rem;
        z-index: 1030;                       /* di atas navbar, di bawah dialog share & lightbox */
        max-width: 26rem;
        margin-inline: auto;
        padding: 1rem 3rem 1rem 1.25rem;     /* ruang kanan untuk tombol tutup */
        color: #dfe2ee;
        font-size: 0.95rem;
        background-color: #1e232d;
        border: 1px solid rgba(128, 131, 255, 0.35);
        border-radius: 1rem;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.55);
        animation: helloPopIn 0.5s ease-out;
    }
    .hello-pop .btn-close {
        position: absolute;
        top: 0;
        right: 0;
        padding: 1rem;                       /* area sentuh 44px di mobile */
        font-size: 0.75rem;
    }
    @media (max-width: 992px) {
        #hello-pop-text {
            zoom: 0.9;
        }
    }
    /* Meluncur naik dari bawah tepi layar. */
    @keyframes helloPopIn {
        from { opacity: 0; transform: translateY(calc(100% + 1rem)); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    var pop = document.getElementById('hello-pop');

    // sessionStorage bertahan selama tab ini terbuka, dan kosong lagi di tab baru.
    function isClosed() {
        try { return sessionStorage.getItem('hello-pop-closed') === '1'; }
        catch (e) { return false; } // storage diblokir browser
    }

    // Jeda 1,5 detik supaya tidak langsung muncul.
    setTimeout(function () {
        if (!isClosed()) { pop.classList.remove('d-none'); }
    }, 1500);

    pop.querySelector('.btn-close').addEventListener('click', function () {
        pop.classList.add('d-none');
        try { sessionStorage.setItem('hello-pop-closed', '1'); } catch (e) {}
    });

    // Tombol back memulihkan halaman apa adanya, termasuk popup yang sudah ditutup di halaman lain.
    window.addEventListener('pageshow', function () {
        if (isClosed()) { pop.classList.add('d-none'); }
    });
})();
</script>
@endpush
