<div class="modal fade" id="sbLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-body p-0 position-relative text-center">
                <button type="button"
                        class="btn sb-lightbox-close rounded-circle position-absolute top-0 end-0 m-3 z-3"
                        data-bs-dismiss="modal" aria-label="Luk">
                    <i class="bi bi-x-lg"></i>
                </button>

                <button type="button" id="sbLightboxPrev"
                        class="btn sb-lightbox-nav rounded-circle position-absolute top-50 start-0 translate-middle-y ms-2 ms-md-3 z-3"
                        aria-label="Forrige">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <img id="sbLightboxImage" src="" alt="Saigoner Bistro"
                     class="img-fluid rounded-4 shadow-lg sb-lightbox-img">

                <button type="button" id="sbLightboxNext"
                        class="btn sb-lightbox-nav rounded-circle position-absolute top-50 end-0 translate-middle-y me-2 ms-md-3 z-3"
                        aria-label="Næste">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <p id="sbLightboxCaption" class="small mt-2 mb-0 text-light"></p>
            </div>
        </div>
    </div>
</div>
