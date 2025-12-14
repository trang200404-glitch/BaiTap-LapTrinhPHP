</div> <!-- end .container từ header -->

<footer class="bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row g-5">
            <!-- Cột 1: Giới thiệu & Social -->
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-4 d-flex align-items-center">
                    <i class="bi bi-shop me-2 fs-3"></i> FashionShop
                </h5>
                <p class="text-white-50 small">
                    Cửa hàng thời trang trực tuyến hàng đầu Việt Nam.<br>
                    Mang đến cho bạn những xu hướng mới nhất với giá tốt nhất!
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="text-white fs-4 hover-opacity"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-4 hover-opacity"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-4 hover-opacity"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="text-white fs-4 hover-opacity"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="text-white fs-4 hover-opacity"><i class="bi bi-twitter"></i></a>
                </div>
            </div>

            <!-- Cột 2: Liên hệ -->
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-4">Liên hệ với chúng tôi</h5>
                <ul class="list-unstyled text-white small">
                    <li class="mb-3"><i class="bi bi-geo-alt me-2"></i> 68 Cầu Giấy, Hà Nội, Việt Nam</li>
                    <li class="mb-3"><i class="bi bi-telephone me-2"></i> Hotline: 0123 456 789</li>
                    <li class="mb-3"><i class="bi bi-envelope me-2"></i> support@fashionshop.vn</li>
                    <li class="mb-3"><i class="bi bi-clock me-2"></i> Thứ 2 - Chủ Nhật: 8:00 - 22:00</li>
                </ul>
            </div>

            <!-- Cột 3: Hỗ trợ -->
            <div class="col-lg-4 col-md-12">
                <h5 class="fw-bold mb-4">Hỗ trợ khách hàng</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none small hover-text-pink">Hướng dẫn mua hàng</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none small hover-text-pink">Chính sách đổi trả</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none small hover-text-pink">Chính sách bảo mật</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none small hover-text-pink">Điều khoản sử dụng</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none small hover-text-pink">Tuyển dụng</a></li>
                </ul>
            </div>
        </div>

        <hr class="my-5 border-secondary">

        <div class="text-center small">
            <span class="text-white-50">© <?= date('Y') ?> FashionShop - Buy everything with style!</span><br>
            <span class="text-white-50">Made with <i class="bi bi-heart-fill text-danger"></i> by Student PHP</span>
        </div>
    </div>
</footer>

<!-- Hiệu ứng hover -->
<style>
    .hover-opacity:hover {
        opacity: 0.7;
        transition: opacity 0.3s;
    }
    .hover-text-pink:hover {
        color: #FF69B4 !important;
        transition: color 0.3s;
    }
</style>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>