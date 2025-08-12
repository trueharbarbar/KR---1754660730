<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="주식회사 하림 - 신선하고 건강한 한국산 닭고기 및 계란 제품을 직접 농장에서 만나보세요. 항생제 없는 프리미엄 품질의 닭고기와 신선한 계란을 온라인으로 주문하세요.">
    <meta name="keywords" content="주식회사 하림, 한국 닭고기, 신선한 계란, 농장 직송, 무항생제 닭, 유기농 닭고기, 온라인 마켓, 닭고기 배달, 계란 판매, 주식회사 하림 농장">
    <title>주식회사 하림 - 신선한 농장 직송 닭고기 & 계란</title>
    
    
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Google Fonts (Noto Sans KR) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;600;700&display=swap">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="content/site.css">
<link rel="icon" type="image/png" href="content/visuals/favicon.png">
</head>
<body>
    <!-- Header/Navbar -->
    <header class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="./">
                <img src="content/visuals/logo.png" alt="주식회사 하림 Logo" class="me-2" style="height: 40px;">
                <span class="fw-bold text-primary">주식회사 하림</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php#hero">홈</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#products">제품</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#about">회사 소개</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#delivery">배송 및 결제</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#reviews">고객 후기</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#contact">문의</a></li>
                    <li class="nav-item">
                        <button class="btn btn-outline-primary position-relative ms-lg-3 mt-2 mt-lg-0" id="cart-icon-btn" data-bs-toggle="modal" data-bs-target="#cartModal">
                            <i class="bi bi-cart-fill me-1"></i> 장바구니
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">0</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="hero" class="hero-section d-flex align-items-center text-white text-center py-5">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <h1 class="display-4 fw-bold mb-3">주식회사 하림: 신선함이 시작되는 곳</h1>
                        <p class="lead mb-4">건강하고 행복한 닭들이 자라는 청정 농장에서, 매일 신선한 닭고기와 계란을 식탁으로 배송합니다.</p>
                        <form class="d-flex justify-content-center mb-4" id="product-search-form">
                            <div class="input-group w-75">
                                <input type="text" class="form-control form-control-lg" placeholder="제품 검색 (예: 계란, 닭고기)" aria-label="제품 검색" id="search-input">
                                <a href="index.php#products" class="btn btn-warning btn-lg" type="submit"><i class="bi bi-search"></i> 검색</a>
                            </div>
                        </form>
                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            <div class="dropdown">
                                <button class="btn btn-outline-light dropdown-toggle" type="button" id="categoryFilter" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-tags"></i> 카테고리
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="categoryFilter" id="category-filter-list">
                                    <li><a class="dropdown-item filter-item active" href="index.php#products" data-filter="all">전체</a></li>
                                    <li><a class="dropdown-item filter-item" href="index.php#products" data-filter="eggs">계란</a></li>
                                    <li><a class="dropdown-item filter-item" href="index.php#products" data-filter="meat">닭고기</a></li>
                                    <li><a class="dropdown-item filter-item" href="index.php#products" data-filter="sets">세트</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="container py-5">
            
<div class="complianceCoreSlot">
<div class="disclaimer" id="disclaimer-policy">
    <div class="intro-section-box">
        주식회사 하림에 오신 것을 환영합니다! 여기에서 귀하의 서비스 사용 및 구매와 관련된 책임의 범위와 제한 사항을 설명합니다. 작성을 시작하기에 앞서, 귀하의 개인정보 보호와 보안을 중시하게 생각합니다.
    </div>
    
    <div class="general-statement">
        주식회사 하림는 본 웹사이트에서 제공되는 모든 제품 및 서비스에 대한 정보를 최대한 정확하게 제공하기 위해 노력하고 있습니다. 그럼에도 불구하고, 정보의 완전성, 진실성, 정확성에 대해서는 보증을 하지 않으며, 업데이트 또는 수정 없이 제공될 수 있습니다. 따라서 서비스를 사용하기 전에 모든 정보와 제품의 세부 사항을 스스로 확인할 책임은 귀하에게 있습니다.
    </div>

    <h2 class="privacy-policy-header">개인정보 보호 정책</h2>
    <div class="privacy-section-block">
        <p>
            주식회사 하림는 귀하의 개인정보 보호와 안정성을 보장하기 위하여 노력하고 있으며, 개인정보를 적법하고 투명하게 처리합니다. 웹사이트를 이용하실 때 제공하신 정보는 귀하에게 최적의 서비스를 제공하기 위한 목적으로만 사용됩니다. 이러한 정보는 관련 법률 및 규정에 따라 보호되며, 제3자에게 양도되지 않습니다.
        </p>
        <p>
            귀하가 제공한 개인정보는 귀하의 동의 없이는 제3자에게 공유되지 않으며, 정보는 관련 법규에서 요구하는 기간 동안만 보유합니다. 또한, 귀하의 요청 시 보유된 개인정보의 삭제 요청이 가능합니다. 이를 수행하기 위해, 귀하는 각종 수정, 삭제, 데이터 접근 관련 요청을 수행할 수 있습니다.
        </p>
    </div>

    <h2 class="cookie-use-header">쿠키 사용</h2>
    <div class="cookies-section-box">
        <p>
            주식회사 하림는 웹사이트에서 사용자 경험을 향상시키기 위해 쿠키를 사용합니다. 쿠키는 서비스 제공자가 사용자의 브라우저로 전송하는 작은 텍스트 파일로, 귀하의 사이트 방문 기록과 경험을 개인화할 수 있게 합니다. 만약 쿠키 사용을 원하지 않으시면, 브라우저 설정을 통해 쿠키를 제한하거나 차단할 수 있습니다.
        </p>
    </div>

    <h2 class="third-party-policy-header">제3자 서비스 및 콘텐츠</h2>
    <div class="third-party-section-container">
        <p>
            주식회사 하림는 때때로 제3자 콘텐츠 및 링크를 포함할 수 있습니다. 이러한 서비스 및 링크에 의해 제공되는 정보나 콘텐츠에 대해 책임을 지지 않을 수 있습니다. 제3자 웹사이트의 사용은 귀하의 책임 하에 이루어지며, 관련 서비스를 사용하기 전에 반드시 해당 사이트의 정책을 검토할 것을 권장합니다.
        </p>
    </div>

    <h2 class="limitations-header">책임의 제한</h2>
    <div class="limits-section-wrap">
        <p>
            주식회사 하림는 사용자의 직접적 또는 간접적으로 발생할 수 있는 모든 손해에 대해 명시적인 법적 책임을 지지 않습니다. 특히, 귀하의 서비스 사용에 따른 데이터 손실, 수익 손실, 또는 기타 경제적 손실에 대해서는 어떠한 책임도 지지 않음을 명확히 합니다. 사용자가 자신의 책임 하에 서비스를 사용하는 것을 이해하고 인정해야 합니다.
        </p>
    </div>

    <h2 class="changes-header">정책 변경 사항</h2>
    <div class="changes-section-box">
        <p>
            본 정책은 2025년 06월 13일을 기준으로 유효하며, 필요에 따라 변경될 수 있습니다. 중요한 변경 사항이 있는 경우, 해당 내용은 사이트에 즉시 반영될 것이며, 변경 후에도 사이트를 지속적으로 사용하시는 것은 변경된 정책에 동의하는 것으로 간주됩니다.
        </p>
    </div>
    
    <div class="agreement">
        본 웹사이트 사용자는 모든 조건에 관하여 충분히 이해하며, 이에 동의합니다. 
    </div>
</div>
</div>

        </div>
    </main>

    <!-- Footer Section -->
    <footer class="footer-section bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0 text-center text-lg-start">
                    <a class="navbar-brand d-flex align-items-center justify-content-center justify-content-lg-start mb-3" href="./">
                        <img src="content/visuals/logo.png" alt="주식회사 하림 Logo" class="me-2" style="height: 40px;">
                        <span class="fw-bold text-white">주식회사 하림</span>
                    </a>
                    <p class="text-muted">신선하고 건강한 닭고기 & 계란을 고객님의 식탁까지.</p>
                    <p class="text-muted small">사업자등록번호: 407-81-10635<br>설립일: 1978년 3월 1일<br>법인형태: 주식회사</p>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h5 class="fw-bold text-white mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#footerAbout" aria-expanded="false" aria-controls="footerAbout">
                                회사 정보 <i class="bi bi-chevron-down d-md-none"></i>
                            </h5>
                            <ul class="list-unstyled collapse show d-md-block" id="footerAbout">
                                <li><a href="index.php#about" class="text-muted text-decoration-none">회사 소개</a></li>
                                <li><a href="index.php#products" class="text-muted text-decoration-none">제품</a></li>
                                <li><a href="index.php#reviews" class="text-muted text-decoration-none">고객 후기</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h5 class="fw-bold text-white mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#footerHelp" aria-expanded="false" aria-controls="footerHelp">
                                고객 지원 <i class="bi bi-chevron-down d-md-none"></i>
                            </h5>
                            <ul class="list-unstyled collapse show d-md-block" id="footerHelp">
                                <li><a href="index.php#delivery" class="text-muted text-decoration-none">배송 및 결제</a></li>
                                <li><a href="index.php#contact" class="text-muted text-decoration-none">문의하기</a></li>
                                <li><a href="refunds-returns.php" class="text-muted text-decoration-none">환불 정책</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h5 class="fw-bold text-white mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#footerLegal" aria-expanded="false" aria-controls="footerLegal">
                                법적 고지 <i class="bi bi-chevron-down d-md-none"></i>
                            </h5>
                            <ul class="list-unstyled collapse show d-md-block" id="footerLegal">
                                <li><a href="privacy.php" class="text-muted text-decoration-none">개인정보처리방침</a></li>
                                <li><a href="terms-of-service.php" class="text-muted text-decoration-none">이용약관</a></li>
                                <li><a href="disclaimer-statement.php" class="text-muted text-decoration-none">면책 조항</a></li>
                                <li><a href="cookie-settings.php" class="text-muted text-decoration-none">쿠키 정책</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center text-muted small mt-4 pt-3 border-top border-secondary">
                &copy; 2025 주식회사 하림. All rights reserved.
            </div>
        </div>
        <!-- Fixed Contact Button for Mobile -->
        <a href="tel:82317721866" class="btn btn-primary btn-lg rounded-circle shadow-lg fixed-contact-btn d-lg-none">
            <i class="bi bi-telephone-fill"></i>
        </a>
    </footer>

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="cartModalLabel"><i class="bi bi-cart-fill me-2"></i> 장바구니</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="cart-items-container">
                        <!-- Cart items will be rendered here -->
                        <p class="text-center text-muted" id="empty-cart-message">장바구니가 비어있습니다.</p>
                    </div>
                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">총 결제 금액:</h4>
                        <h4 class="mb-0 text-primary fw-bold" id="cart-total-price">0원</h4>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-success btn-lg" id="checkout-btn">주문하기</button>
                    </div>
                    <p class="text-muted small mt-3 text-center">
                        배송 및 결제는 주문 단계에서 상세히 안내됩니다.<br>
                        (온라인 결제, 무통장 입금, 신용카드 등)
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="checkoutModalLabel"><i class="bi bi-credit-card-fill me-2"></i> 주문 정보 입력</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="checkout-form" action="order-success.php" method="POST">
                        <input type="hidden" name="selected-products" id="checkout-products-hidden-input">
                        <div class="mb-3">
                            <label for="checkoutName" class="form-label">이름 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="checkoutName" name="name" placeholder="홍길동" required pattern="^[가-힣]{2,4}$" title="한글 2~4자로 입력해주세요.">
                            <div class="form-text text-muted">예: 홍길동 (한글 2~4자)</div>
                        </div>
                        <div class="mb-3">
                            <label for="checkoutEmail" class="form-label">이메일 <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="checkoutEmail" name="email" placeholder="example@harim.co.kr" required pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="유효한 이메일 주소를 입력해주세요.">
                            <div class="form-text text-muted">예: user@example.com</div>
                        </div>
                        <div class="mb-3">
                            <label for="checkoutPhone" class="form-label">전화번호 <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="checkoutPhone" name="phone" placeholder="010-1234-5678" required pattern="^01(?:0|1|[6-9])-(?:\d{3}|\d{4})-\d{4}$" title="010-1234-5678 형식으로 입력해주세요.">
                            <div class="form-text text-muted">예: 010-1234-5678</div>
                        </div>
                        <div class="mb-3">
                            <label for="checkoutAddress" class="form-label">주소 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="checkoutAddress" name="address" placeholder="서울시 강남구 테헤란로 123" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="checkoutCity" class="form-label">도시 <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="checkoutCity" name="city" placeholder="서울" required>
                            </div>
                            <div class="col-md-6">
                                <label for="checkoutZip" class="form-label">우편번호 <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="checkoutZip" name="zip_code" placeholder="06130" required pattern="^\d{5}$" title="5자리 숫자로 입력해주세요.">
                                <div class="form-text text-muted">예: 06130 (5자리 숫자)</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="deliveryService" class="form-label">배송 서비스 선택 <span class="text-danger">*</span></label>
                            <select class="form-select" id="deliveryService" name="delivery_service" required>
                                <option value="">선택하세요...</option>
                                <option value="standard">일반 배송 (3,000원)</option>
                                <option value="express">익일 특급 배송 (5,000원)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="checkoutComment" class="form-label">추가 요청사항</label>
                            <textarea class="form-control" id="checkoutComment" name="comment" rows="3" placeholder="문 앞에 놓아주세요 등"></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">주문 완료하기</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Confirmation Modal -->
    <div class="modal fade" id="orderConfirmationModal" tabindex="-1" aria-labelledby="orderConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="orderConfirmationModalLabel"><i class="bi bi-check-circle-fill me-2"></i> 주문이 성공적으로 접수되었습니다!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="lead mb-3">주식회사 하림을 이용해주셔서 감사합니다!</p>
                    <p>주문 번호: <strong id="order-id"></strong></p>
                    <p>주문 확인 및 배송 정보는 입력하신 이메일로 발송되었습니다.</p>
                    <p class="text-muted small">궁금한 점이 있으시면 언제든지 고객센터로 문의해주세요.</p>
                    <button type="button" class="btn btn-primary mt-3" data-bs-dismiss="modal">확인</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cookie Consent Modal -->
    <div class="modal fade" id="cookieConsentModal" tabindex="-1" aria-labelledby="cookieConsentModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="cookieConsentModalLabel"><i class="bi bi-cookie me-2"></i> 쿠키 사용 동의</h5>
                </div>
                <div class="modal-body p-4">
                    <p>저희 웹사이트는 더 나은 사용자 경험을 제공하기 위해 쿠키를 사용합니다. 쿠키 사용에 동의해 주세요.</p>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cookieMandatory" checked disabled>
                        <label class="form-check-label" for="cookieMandatory">
                            필수 쿠키 (사이트 운영에 필수적)
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cookieAnalytics">
                        <label class="form-check-label" for="cookieAnalytics">
                            분석 쿠키 (사이트 개선을 위한 익명 데이터 수집)
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="cookieMarketing">
                        <label class="form-check-label" for="cookieMarketing">
                            마케팅 쿠키 (개인 맞춤형 광고 제공)
                        </label>
                    </div>
                    <p class="small text-muted">자세한 내용은 <a href="cookie-settings.php" class="text-decoration-none text-primary">쿠키 정책</a>을 참조하세요.</p>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="rejectCookiesBtn">거부</button>
                    <div>
                        <button type="button" class="btn btn-secondary me-2" id="customizeCookiesBtn">설정</button>
                        <button type="button" class="btn btn-primary" id="acceptAllCookiesBtn">모두 수락</button>
                    </div>
                </div>
                <div class="modal-footer justify-content-center d-none" id="cookieSettingsFooter">
                    <button type="button" class="btn btn-success" id="saveCookieSelectionBtn">선택 저장</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle (includes Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JavaScript -->
    <script src="content/app.js"></script>
</body>
</html>