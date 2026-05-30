<?php 
include "connection.php";
include 'include/header.php'; 
?>

<!-- Title -->
<section class="our-menu sec-pad bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="text-center head1 pt-5">
                    <h1 class="page-title" data-aos="fade-up" data-aos-delay="0">Our Gallery</h1>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Title End -->

<!-- Filter Buttons -->
<section class="pt-4 pb-0">
    <div class="container text-center">
        <div class="btn-group" role="group">
            <button class="btn btn-outline-primary active" onclick="filterGallery('all', this)">
                <i class="fas fa-th me-1"></i> All
            </button>
            <button class="btn btn-outline-primary" onclick="filterGallery('image', this)">
                <i class="fas fa-image me-1"></i> Images
            </button>
            <button class="btn btn-outline-primary" onclick="filterGallery('video', this)">
                <i class="fas fa-video me-1"></i> Videos
            </button>
        </div>
    </div>
</section>

<!-- Gallery -->
<section class="sec-pad">
    <div class="container">

        <?php
        $sql    = "SELECT * FROM `media` ORDER BY `uploaded_at` DESC";
        $result = mysqli_query($conn, $sql);
        $media  = [];
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $media[] = $row;
            }
        }
        ?>

        <?php if (empty($media)): ?>
            <div class="text-center py-5">
                <i class="fas fa-images fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No media found</h4>
            </div>
        <?php else: ?>

        <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-md-3" id="galleryGrid">
            <?php foreach ($media as $index => $item): ?>
                <?php
                    $delay     = ($index % 6) * 100;
                    $file_path = "admin/" . $item['file_path'];
                    $is_video  = $item['file_type'] === 'video';
                ?>
                <div class="col gallery-col" 
                     data-type="<?= $item['file_type'] ?>"
                     data-aos="fade-up" 
                     data-aos-delay="<?= $delay ?>">

                    <div class="gallery-item position-relative overflow-hidden"
                         style="cursor:pointer; border-radius:10px;"
                         onclick="openLightbox(<?= $index ?>)">

                        <?php if ($is_video): ?>
                            <!-- Video Thumbnail -->
                            <video class="img-fluid w-100"
                                   style="height:220px; object-fit:cover; display:block;"
                                   muted preload="metadata">
                                <source src="<?= htmlspecialchars($file_path) ?>" 
                                        type="<?= htmlspecialchars($item['mime_type']) ?>">
                            </video>
                            <!-- Play Icon Overlay -->
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex 
                                        align-items-center justify-content-center"
                                 style="background:rgba(0,0,0,0.3); border-radius:10px;">
                                <i class="fas fa-play-circle fa-4x text-white"></i>
                            </div>
                        <?php else: ?>
                            <!-- Image -->
                            <img src="<?= htmlspecialchars($file_path) ?>"
                                 class="img-fluid w-100"
                                 style="height:220px; object-fit:cover; display:block; border-radius:10px;"
                                 alt="<?= htmlspecialchars($item['gallery_name']) ?>">
                        <?php endif; ?>

                        <!-- Hover Overlay -->
                        <div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100 
                                    d-flex flex-column align-items-center justify-content-center"
                             style="background:rgba(0,0,0,0.5); opacity:0; transition:0.3s; 
                                    border-radius:10px;">
                            <i class="fas <?= $is_video ? 'fa-play-circle' : 'fa-search-plus' ?> 
                                         fa-3x text-white mb-2"></i>
                            <span class="text-white fw-bold small">
                                <?= htmlspecialchars($item['gallery_name']) ?>
                            </span>
                            <span class="badge <?= $is_video ? 'bg-success' : 'bg-primary' ?> mt-1">
                                <?= strtoupper($item['file_type']) ?>
                            </span>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>

        <!-- Lightbox Modal -->
        <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content bg-dark border-0">
                    <div class="modal-body p-0 position-relative">

                        <!-- Close Button -->
                        <button type="button" 
                                class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                                style="z-index:1060;" 
                                data-bs-dismiss="modal" 
                                aria-label="Close">
                        </button>

                        <!-- Caption -->
                        <div class="text-center text-white py-2 small" id="lightboxCaption"></div>

                        <!-- Carousel -->
                        <div id="lightboxCarousel" class="carousel slide" data-bs-interval="false">
                            <div class="carousel-inner" id="lightboxInner"></div>

                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#lightboxCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#lightboxCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>

                        <!-- Counter -->
                        <div class="text-center text-white py-2" id="lightboxCounter"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- Gallery End -->

<style>
.gallery-item:hover .gallery-overlay {
    opacity: 1 !important;
}
.gallery-item {
    transition: transform 0.3s;
}
.gallery-item:hover {
    transform: scale(1.02);
}
</style>

<!-- Media Data for JS -->
<script>
const mediaItems = <?php echo json_encode(array_map(function($item) {
    return [
        'file_path'    => 'admin/' . $item['file_path'],
        'file_type'    => $item['file_type'],
        'mime_type'    => $item['mime_type'],
        'gallery_name' => $item['gallery_name'],
    ];
}, $media)); ?>;

// ---------- Lightbox ----------
function openLightbox(startIndex) {
    const inner   = document.getElementById('lightboxInner');
    const caption = document.getElementById('lightboxCaption');
    const counter = document.getElementById('lightboxCounter');
    inner.innerHTML = '';

    mediaItems.forEach((item, i) => {
        const div = document.createElement('div');
        div.className = 'carousel-item' + (i === startIndex ? ' active' : '');
        div.style.cssText = 'background:#000;';

        if (item.file_type === 'video') {
            div.innerHTML = `
                <video controls autoplay class="d-block mx-auto"
                       style="max-height:75vh; max-width:100%;">
                    <source src="${item.file_path}" type="${item.mime_type}">
                    Your browser does not support the video tag.
                </video>`;
        } else {
            div.innerHTML = `
                <img src="${item.file_path}" 
                     class="d-block mx-auto"
                     style="max-height:75vh; max-width:100%; object-fit:contain;"
                     alt="${item.gallery_name}">`;
        }

        inner.appendChild(div);
    });

    caption.textContent = mediaItems[startIndex].gallery_name;
    counter.textContent = (startIndex + 1) + ' / ' + mediaItems.length;

    const modal    = new bootstrap.Modal(document.getElementById('lightboxModal'));
    const carousel = document.getElementById('lightboxCarousel');
    modal.show();

    // Update caption & counter on slide change
    carousel.addEventListener('slid.bs.carousel', function(e) {
        const idx = e.to;
        caption.textContent = mediaItems[idx].gallery_name;
        counter.textContent = (idx + 1) + ' / ' + mediaItems.length;

        // Pause all videos, play active one
        document.querySelectorAll('#lightboxInner video').forEach(v => v.pause());
        const activeVideo = carousel.querySelector('.carousel-item.active video');
        if (activeVideo) activeVideo.play();
    });

    // Stop videos when modal closes
    document.getElementById('lightboxModal').addEventListener('hidden.bs.modal', function() {
        document.querySelectorAll('#lightboxInner video').forEach(v => v.pause());
    }, { once: true });
}

// ---------- Filter ----------
function filterGallery(type, btn) {
    document.querySelectorAll('.btn-group .btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('.gallery-col').forEach(col => {
        if (type === 'all' || col.dataset.type === type) {
            col.style.display = '';
        } else {
            col.style.display = 'none';
        }
    });
}
</script>

<?php include 'include/footer.php'; ?>