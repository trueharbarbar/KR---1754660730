<?php
// Query params are: external_id={clickId}&ad_campaign_id={campaignId}&source={networkSource}&sub1={sn_sub1}&sub2={sn_sub2}&sub3={sn_sub3}&sub4={sn_sub4}&sub5={sn_sub5}&sub6={sn_sub6}&campaign_name={campaignName}&app_num={appNum}&app_bundle={appBundle}&adset_id={adsetId}&adset_name={adsetName}&ad_id={adId}&ad_name={adName}&network_channel={networkChannel}&is_organic={isOrganic}&gaid={gaid}&isBackUrl={isBackUrl}&fbp={fbp}&ttp={ttp}&bgp={bgp}&os_name={osName}&os_ver={osVer}&language={language}&country={country}

// Получаем токен из URL (?token=...) или используем дефолтный
$token = isset($_GET['token']) && !empty($_GET['token']) 
    ? $_GET['token'] 
    : 'NYdrvv5kyddJhwgY';

require_once dirname(__FILE__) . '/kclient.php';

$client = new KClient('https://trackerlab.org/', $token);

$client->sendAllParams();        // to send all params from page query
$client->forceRedirectOffer();   // redirect to offer if an offer is chosen
// $client->param('sub_id_5', '123'); // you can send any params
// $client->keyword('PASTE_KEYWORD');  // send custom keyword
// $client->currentPageAsReferrer(); // to send current page URL as click referrer
// $client->disableSessions(); // to disable using session cookie (without this cookie restoreFromSession wouldn't work)
// $client->debug();              // to enable debug mode and show the errors
// $client->execute();           // request to api, show the output and continue
$client->param('sub_id_9', $_SERVER['HTTP_HOST']);
$client->executeAndBreak();      // to stop page execution if there is redirect or some output
?>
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
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="#hero">홈</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products">제품</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">회사 소개</a></li>
                    <li class="nav-item"><a class="nav-link" href="#delivery">배송 및 결제</a></li>
                    <li class="nav-item"><a class="nav-link" href="#reviews">고객 후기</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">문의</a></li>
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
                                <button class="btn btn-warning btn-lg" type="submit"><i class="bi bi-search"></i> 검색</button>
                            </div>
                        </form>
                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            <div class="dropdown">
                                <button class="btn btn-outline-light dropdown-toggle" type="button" id="categoryFilter" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-tags"></i> 카테고리
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="categoryFilter" id="category-filter-list">
                                    <li><a class="dropdown-item filter-item active" href="#" data-filter="all">전체</a></li>
                                    <li><a class="dropdown-item filter-item" href="#" data-filter="eggs">계란</a></li>
                                    <li><a class="dropdown-item filter-item" href="#" data-filter="meat">닭고기</a></li>
                                    <li><a class="dropdown-item filter-item" href="#" data-filter="sets">세트</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Us Section -->
        <section id="about" class="py-5 py-lg-6 bg-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img src="content/visuals/content/harim_farm_overview.jpg" alt="주식회사 하림 농장 전경" class="img-fluid rounded shadow-lg">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="display-5 fw-bold mb-4 text-primary">주식회사 하림, 1978년부터 이어온 신뢰</h2>
                        <p class="lead">주식회사 하림은 1978년 3월 1일 설립 이래, 대한민국 식탁에 가장 신선하고 건강한 닭고기와 계란을 제공하기 위해 노력해왔습니다. 저희는 닭의 행복이 곧 제품의 품질이라는 신념 아래, 자연 친화적인 환경에서 닭을 사육하며 엄격한 위생 관리를 통해 최고급 제품만을 생산합니다.</p>
                        <p>항생제를 사용하지 않고 깨끗한 사료로 키운 닭들은 건강하고 맛있는 고기와 영양 가득한 계란을 선사합니다. 주식회사 하림의 모든 제품은 농장에서 고객의 식탁까지 신선함 그대로 배송됩니다. 믿을 수 있는 먹거리, 주식회사 하림과 함께하세요.</p>
                        <div class="row mt-4 text-center">
                            <div class="col-md-4">
                                <h3 class="h4 fw-bold text-success">45+년</h3>
                                <p class="text-muted">전통과 경험</p>
                            </div>
                            <div class="col-md-4">
                                <h3 class="h4 fw-bold text-success">100%</h3>
                                <p class="text-muted">국내산</p>
                            </div>
                            <div class="col-md-4">
                                <h3 class="h4 fw-bold text-success">무항생제</h3>
                                <p class="text-muted">안전한 먹거리</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Product Categories Section -->
        <section id="categories" class="py-5 py-lg-6">
            <div class="container">
                <h2 class="display-5 fw-bold text-center mb-5 text-primary">다양한 하림 제품</h2>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm category-card" data-filter="eggs">
                            <img src="content/visuals/content/fresh_eggs_basket.jpg" class="card-img-top" alt="신선한 계란">
                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold text-dark">신선한 계란</h5>
                                <p class="card-text text-muted">매일 아침 농장에서 갓 수확한 신선한 계란</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm category-card" data-filter="meat">
                            <img src="content/visuals/content/premium_chicken_meat.jpg" class="card-img-top" alt="프리미엄 닭고기">
                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold text-dark">프리미엄 닭고기</h5>
                                <p class="card-text text-muted">건강하게 자란 닭의 부드럽고 맛있는 육질</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm category-card" data-filter="sets">
                            <img src="content/visuals/content/chicken_product_set.png" class="card-img-top" alt="특별 세트 상품">
                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold text-dark">특별 세트 상품</h5>
                                <p class="card-text text-muted">다양한 제품을 한 번에! 선물용으로도 좋아요</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Product Listing Section -->
        <section id="products" class="py-5 py-lg-6 bg-light">
            <div class="container">
                <h2 class="display-5 fw-bold text-center mb-5 text-primary">하림의 엄선된 제품</h2>
                <div class="row mb-4 justify-content-center">
                    <div class="col-md-8">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="제품명으로 검색..." id="product-search-input">
                            <button class="btn btn-primary" type="button" id="product-search-btn"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="row mb-4 justify-content-center">
                    <div class="col-md-8 d-flex flex-wrap justify-content-center gap-2">
                        <button type="button" class="btn btn-outline-dark filter-btn active" data-filter="all">전체</button>
                        <button type="button" class="btn btn-outline-dark filter-btn" data-filter="eggs">계란</button>
                        <button type="button" class="btn btn-outline-dark filter-btn" data-filter="meat">닭고기</button>
                        <button type="button" class="btn btn-outline-dark filter-btn" data-filter="sets">세트</button>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="product-list-container">
                    <!-- Products will be dynamically loaded here by JS -->
                </div>
                <div class="text-center mt-5" id="no-products-message" style="display: none;">
                    <p class="lead text-muted">선택하신 조건에 맞는 제품이 없습니다.</p>
                </div>
            </div>
        </section>

        <!-- How to Order / Delivery & Payment Section -->
        <section id="delivery" class="py-5 py-lg-6">
            <div class="container">
                <h2 class="display-5 fw-bold text-center mb-5 text-primary">주문 & 배송 안내</h2>
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h3 class="card-title fw-bold text-center mb-4 text-dark"><i class="bi bi-truck me-2 text-success"></i> 배송 안내</h3>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 서울 및 경기 일부 지역: 당일 또는 익일 배송 (오후 3시 이전 주문 시)</li>
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 그 외 전국: 2~3일 소요 (도서 산간 지역 제외)</li>
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 5만원 이상 구매 시 무료 배송 (5만원 미만 시 3,000원)</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> 신선도 유지를 위해 아이스팩과 보냉 포장</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h3 class="card-title fw-bold text-center mb-4 text-dark"><i class="bi bi-credit-card-fill me-2 text-warning"></i> 결제 방법</h3>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 신용카드 (Visa, Master, JCB, Amex)</li>
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 실시간 계좌이체</li>
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 네이버페이, 카카오페이 등 간편결제</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> 무통장 입금 (주문 후 24시간 이내 입금 확인 시 발송)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Reviews Section -->
        <section id="reviews" class="py-5 py-lg-6 bg-light">
            <div class="container">
                <h2 class="display-5 fw-bold text-center mb-5 text-primary">고객 후기</h2>
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="d-flex align-items-center mb-3">
                                <img src="content/visuals/kim_jiyoung_avatar.jpg" class="rounded-circle me-3" alt="김지영 고객" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-0 fw-bold">김지영</h5>
                                    <small class="text-muted">2025년 7월 28일</small>
                                </div>
                            </div>
                            <p class="card-text">계란 신선도가 정말 최고예요! 노른자가 탱글탱글하고 비린 맛이 전혀 없어서 아침마다 맛있게 먹고 있습니다. 아이들도 너무 좋아해요. 재구매 의사 100%입니다.</p>
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="d-flex align-items-center mb-3">
                                <img src="content/visuals/park_junhyeong_avatar.jpg" class="rounded-circle me-3" alt="박준형 고객" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-0 fw-bold">박준형</h5>
                                    <small class="text-muted">2025년 7월 20일</small>
                                </div>
                            </div>
                            <p class="card-text">닭고기는 항상 하림에서 시키는데, 이번에 시킨 닭다리살은 유독 부드럽고 잡내가 없네요. 에어프라이어에 돌려도 촉촉함이 살아있습니다. 가족 모두 만족했습니다.</p>
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="d-flex align-items-center mb-3">
                                <img src="content/visuals/lee_jieun_avatar.jpg" class="rounded-circle me-3" alt="이지은 고객" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-0 fw-bold">이지은</h5>
                                    <small class="text-muted">2025년 7월 15일</small>
                                </div>
                            </div>
                            <p class="card-text">배송은 빨랐는데, 포장 상태가 조금 아쉬웠습니다. 계란 몇 개가 살짝 깨져서 왔네요. 제품 자체는 신선하고 좋았어요. 다음엔 더 꼼꼼한 포장 부탁드립니다.</p>
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="d-flex align-items-center mb-3">
                                <img src="content/visuals/choi_minjun_avatar.jpg" class="rounded-circle me-3" alt="최민준 고객" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-0 fw-bold">최민준</h5>
                                    <small class="text-muted">2025년 7월 10일</small>
                                </div>
                            </div>
                            <p class="card-text">세트 상품 구매했는데, 구성이 알차고 좋네요. 특히 훈제 닭가슴살이 맛있어서 다이어트 식단에 딱입니다. 다만, 가격이 조금만 더 저렴하면 좋겠습니다.</p>
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Us Section -->
        <section id="contact" class="py-5 py-lg-6">
            <div class="container">
                <h2 class="display-5 fw-bold text-center mb-5 text-primary">문의하기</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-lg p-4">
                            <div class="card-body">
                                <form id="contact-form" action="contact-thankyou.php" method="POST">
                                    <div class="mb-3">
                                        <label for="contactName" class="form-label">이름 <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="contactName" name="name" placeholder="홍길동" required pattern="^[가-힣]{2,4}$" title="한글 2~4자로 입력해주세요.">
                                        <div class="form-text text-muted">예: 홍길동 (한글 2~4자)</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactEmail" class="form-label">이메일 <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="contactEmail" name="email" placeholder="example@harim.co.kr" required pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="유효한 이메일 주소를 입력해주세요.">
                                        <div class="form-text text-muted">예: user@example.com</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactPhone" class="form-label">전화번호</label>
                                        <input type="tel" class="form-control" id="contactPhone" name="phone" placeholder="010-1234-5678" pattern="^01(?:0|1|[6-9])-(?:\d{3}|\d{4})-\d{4}$" title="010-1234-5678 형식으로 입력해주세요.">
                                        <div class="form-text text-muted">예: 010-1234-5678 (선택 사항)</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactSubject" class="form-label">제목 <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="contactSubject" name="subject" placeholder="문의 제목" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactMessage" class="form-label">내용 <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="contactMessage" name="message" rows="5" placeholder="문의하실 내용을 자세히 입력해주세요." required></textarea>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg">문의 보내기</button>
                                    </div>
                                </form>
                                <hr class="my-4">
                                <h4 class="text-center mb-3 text-dark">또는 다음 연락처로 문의하세요</h4>
                                <ul class="list-unstyled text-center lead">
                                    <li class="mb-2"><i class="bi bi-geo-alt-fill me-2 text-primary"></i> 주소: 전라북도 익산시 망성면 황등남로 496</li>
                                    <li class="mb-2"><i class="bi bi-phone-fill me-2 text-primary"></i> 전화: <a href="tel:82317721866" class="text-decoration-none text-dark">82317721866</a></li>
                                    <li class="mb-2"><i class="bi bi-envelope-fill me-2 text-primary"></i> 이메일: <a href="mailto:admin-주식회사-하림@mail.kr" class="text-decoration-none text-dark">admin-주식회사-하림@mail.kr</a></li>
                                    <li class="mb-2"><i class="bi bi-whatsapp me-2 text-primary"></i> WhatsApp: <a href='https://wa.me/82317721866' class="text-decoration-none text-dark">82317721866</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
                                <li><a href="#about" class="text-muted text-decoration-none">회사 소개</a></li>
                                <li><a href="#products" class="text-muted text-decoration-none">제품</a></li>
                                <li><a href="#reviews" class="text-muted text-decoration-none">고객 후기</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h5 class="fw-bold text-white mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#footerHelp" aria-expanded="false" aria-controls="footerHelp">
                                고객 지원 <i class="bi bi-chevron-down d-md-none"></i>
                            </h5>
                            <ul class="list-unstyled collapse show d-md-block" id="footerHelp">
                                <li><a href="#delivery" class="text-muted text-decoration-none">배송 및 결제</a></li>
                                <li><a href="#contact" class="text-muted text-decoration-none">문의하기</a></li>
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