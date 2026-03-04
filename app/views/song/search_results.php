<?php include $_SERVER['DOCUMENT_ROOT'] . '/webnghenhac/app/views/shares/header.php'; ?>
<div class="container mt-5 search-results">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4 fw-bold text-capitalize">Kết quả tìm kiếm: <span class="text-primary">"<?= htmlspecialchars($searchTerm) ?>"</span></h2>

            <ul class="nav nav-tabs rounded-pill mb-4 overflow-hidden" id="searchTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-2" id="songs-tab" data-bs-toggle="tab" data-bs-target="#songs" type="button" role="tab" aria-controls="songs" aria-selected="true">
                        Bài hát <span class="badge bg-primary rounded-pill ms-2"><?= count($results['songs'] ?? []) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2" id="artists-tab" data-bs-toggle="tab" data-bs-target="#artists" type="button" role="tab" aria-controls="artists" aria-selected="false">
                        Nghệ sĩ <span class="badge bg-primary rounded-pill ms-2"><?= count($results['artists'] ?? []) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab" aria-controls="categories" aria-selected="false">
                        Thể loại <span class="badge bg-primary rounded-pill ms-2"><?= count($results['categories'] ?? []) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2" id="backgrounds-tab" data-bs-toggle="tab" data-bs-target="#backgrounds" type="button" role="tab" aria-controls="backgrounds" aria-selected="false">
                        Nền nhạc <span class="badge bg-primary rounded-pill ms-2"><?= count($results['backgrounds'] ?? []) ?></span>
                    </button>
                </li>
            </ul>

            <div class="tab-content p-4 rounded shadow tab-content-dark">
                <div class="tab-pane fade show active" id="songs" role="tabpanel" aria-labelledby="songs-tab">
                    <?php if (!empty($results['songs'])): ?>
                        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4 song-list-container">
                            <?php foreach ($results['songs'] as $song): ?>
                                <div class="col">
                                    <a href="/webnghenhac/song/play/<?= $song['id'] ?>" class="text-decoration-none song-card">
                                        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden hover-shadow transition-all">
                                            <div class="position-relative">
                                                <img src="<?= !empty($song['image']) ? htmlspecialchars('/webnghenhac/' . $song['image']) : '/webnghenhac/assets/uploads/image/default.jpg' ?>"
                                                     class="card-img-top rounded-top"
                                                     alt="<?= htmlspecialchars($song['nameSong']) ?>"
                                                     loading="lazy"
                                                     style="height: 180px; object-fit: cover;">
                                            </div>
                                            <div class="card-body p-3">
                                                <h6 class="card-title text-truncate fw-semibold mb-2"><?= htmlspecialchars($song['nameSong']) ?></h6>
                                                <p class="card-text text-white text-truncate small mb-0">
                                                    <?= htmlspecialchars($song['nameArtist'] ?? 'Nghệ sĩ không xác định') ?>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-music fa-3x text-white mb-3"></i>
                            <p class="text-white fw-light">Không tìm thấy bài hát phù hợp</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="artists" role="tabpanel" aria-labelledby="artists-tab">
                    <?php if (!empty($results['artists'])): ?>
                        <div class="row row-cols-3 row-cols-sm-4 row-cols-md-5 row-cols-lg-6 g-4">
                            <?php foreach ($results['artists'] as $artist): ?>
                                <div class="col">
                                    <div class="card h-100 border-0 text-center shadow-sm rounded-3 overflow-hidden hover-shadow transition-all artist-card">
                                        <a href="/webnghenhac/artist/view/<?= $artist['id'] ?>" class="text-decoration-none">
                                            <div class="card-img-top rounded-circle overflow-hidden mx-auto mt-3">
                                                <img src="<?= !empty($artist['image']) ? htmlspecialchars('/webnghenhac/' . $artist['image']) : '/webnghenhac/assets/uploads/image/default.jpg' ?>"
                                                     alt="<?= htmlspecialchars($artist['nameArtist']) ?>"
                                                     loading="lazy"
                                                     style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div class="card-body p-3">
                                                <h6 class="card-title fw-semibold mb-1"><?= htmlspecialchars($artist['nameArtist']) ?></h6>
                                                <?php if (!empty($artist['genre'])): ?>
                                                    <p class="text-white small text-truncate mb-0"><?= htmlspecialchars($artist['genre']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-user fa-3x text-white mb-3"></i>
                            <p class="text-white fw-light">Không tìm thấy nghệ sĩ phù hợp</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
                    <?php if (!empty($results['categories'])): ?>
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                            <?php foreach ($results['categories'] as $category): ?>
                                <div class="col">
                                    <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden hover-shadow transition-all category-card">
                                        <a href="/webnghenhac/category/view/<?= $category['id'] ?>" class="text-decoration-none text-dark">
                                            <div class="card-body text-center p-4">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                                    <i class="fas fa-tag fa-lg text-primary"></i>
                                                </div>
                                                <h5 class="card-title h6 fw-semibold mb-2"><?= htmlspecialchars($category['NAME']) ?></h5>
                                                <?php if (!empty($category['description'])): ?>
                                                    <p class="card-text text-white small text-truncate"><?= htmlspecialchars($category['description']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-tag fa-3x text-white mb-3"></i>
                            <p class="text-white fw-light">Không tìm thấy thể loại phù hợp</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="backgrounds" role="tabpanel" aria-labelledby="backgrounds-tab">
                    <?php if (!empty($results['backgrounds'])): ?>
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                            <?php foreach ($results['backgrounds'] as $background): ?>
                                <div class="col">
                                    <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden hover-shadow transition-all background-card">
                                        <a href="/webnghenhac/background/view/<?= $background['id'] ?>" class="text-decoration-none text-dark">
                                            <div class="card-body text-center p-4">
                                                <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                                    <i class="fas fa-headphones fa-lg text-info"></i>
                                                </div>
                                                <h5 class="card-title h6 fw-semibold mb-2"><?= htmlspecialchars($background['nameMusic_bg']) ?></h5>
                                                <?php if (!empty($background['description'])): ?>
                                                    <p class="card-text text-white small text-truncate"><?= htmlspecialchars($background['description']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-headphones fa-3x text-white mb-3"></i>
                            <p class="text-white fw-light">Không tìm thấy nền nhạc phù hợp</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/search_results.css">