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
<div id="deliveryPaymentInfo" class="mainContentArea">
    <div class="introSection">
        <h2 class="sectionTitle">배송 및 결제 안내</h2>
        <p class="introText">
            주식회사 하림을(를) 찾아주셔서 진심으로 감사합니다. 고객님의 소중한 쇼핑 경험이 더욱 편리하고 안전하게 이루어질 수 있도록, 주문하신 상품의 배송 및 결제에 대한 모든 상세 정보를 투명하게 안내해 드립니다. 저희는 고객님의 기대에 부응하는 신속하고 정확한 서비스를 제공하기 위해 최선을 다하고 있습니다. 궁금하신 점이 있으시면 언제든지 고객센터로 문의해 주십시오.
        </p>
    </div>

    <div id="deliveryDetails" class="infoBlock deliveryInfo">
        <h3 class="blockHeader">배송 안내</h3>
        <p class="blockDescription">
            주문하신 상품이 고객님의 손에 안전하게 전달될 수 있도록, 주식회사 하림은(는) 신뢰할 수 있는 배송 파트너와 함께 최적의 배송 서비스를 제공합니다.
        </p>

        <div class="deliveryMethodSection">
            <h4 class="subHeader">1. 배송 방법</h4>
            <ul class="methodList">
                <li class="methodItem">
                    <strong class="methodName">표준 택배 배송:</strong>
                    <p class="methodDescription">
                        대부분의 상품은 국내 주요 택배사(CJ대한통운, 우체국 택배 등)를 통해 배송됩니다. 주문이 완료되면 상품 준비 및 포장 과정을 거쳐 안전하게 출고되며, 배송 상황은 운송장 번호를 통해 실시간으로 추적하실 수 있습니다. 고객님의 문 앞까지 안전하게 전달될 수 있도록 세심한 주의를 기울입니다.
                    </p>
                </li>
                <li class="methodItem">
                    <strong class="methodName">특수 상품 및 대형 가전 배송:</strong>
                    <p class="methodDescription">
                        부피가 크거나 파손 위험이 높은 상품, 또는 설치가 필요한 특정 상품의 경우, 전문 배송팀 또는 협력 업체의 별도 배송 서비스가 제공될 수 있습니다. 이 경우, 주문 후 고객님께 개별적으로 연락을 드려 배송 일정과 절차에 대해 상세히 안내해 드립니다.
                    </p>
                </li>
            </ul>
        </div>

        <div class="deliveryRegionSection">
            <h4 class="subHeader">2. 배송 가능 지역</h4>
            <p class="regionDescription">
                저희 주식회사 하림은(는) 대한민국 전 지역으로 배송이 가능합니다. 단, 제주도를 포함한 도서 산간 지역 및 일부 특수 지역의 경우, 배송에 추가 비용이 발생하거나 배송 기간이 다소 지연될 수 있습니다. 정확한 추가 배송비는 주문 시 배송지 정보를 입력하는 단계에서 자동으로 계산되어 표시됩니다. 고객님께서는 결제 전 최종 금액을 확인하실 수 있습니다.
            </p>
        </div>

        <div class="deliveryTimeSection">
            <h4 class="subHeader">3. 배송 기간</h4>
            <ul class="timeList">
                <li class="timeItem">
                    <strong class="timeType">주문 확인 및 상품 준비:</strong>
                    <p class="timeDetail">
                        결제 완료 후, 영업일 기준 1~3일 이내에 주문하신 상품의 준비 및 포장이 완료되어 택배사로 인계됩니다. (주말 및 공휴일은 배송 준비 기간에 포함되지 않습니다.)
                    </p>
                </li>
                <li class="timeItem">
                    <strong class="timeType">배송 완료까지:</strong>
                    <p class="timeDetail">
                        상품이 출고된 날로부터 영업일 기준 1~3일 이내에 배송이 완료됩니다. 택배사의 물류 상황, 기상 악화, 명절 등 특수 기간에는 배송이 예상보다 지연될 수 있음을 양해 부탁드립니다.
                    </p>
                </li>
                <li class="timeItem">
                    <strong class="timeType">예약/주문 제작 상품:</strong>
                    <p class="timeDetail">
                        예약 판매 상품 또는 고객님의 요청에 따라 특별히 제작되는 상품의 경우, 상품 상세 페이지에 명시된 별도의 배송 기간이 적용됩니다. 이 경우 예상 배송일정을 주문 시 또는 개별 안내를 통해 미리 알려드립니다.
                    </p>
                </li>
            </ul>
        </div>

        <div class="deliveryCostSection">
            <h4 class="subHeader">4. 배송 비용</h4>
            <ul class="costList">
                <li class="costItem">
                    <strong class="costType">기본 배송비:</strong>
                    <p class="costDetail">
                        모든 주문에 대해 기본 배송비 3,000원이 부과됩니다.
                    </p>
                </li>
                <li class="costItem">
                    <strong class="costType">무료 배송 혜택:</strong>
                    <p class="costDetail">
                        총 구매 금액이 50,000원 이상인 경우, 무료 배송 혜택이 제공됩니다.
                    </p>
                </li>
                <li class="costItem">
                    <strong class="costType">도서 산간 추가 배송비:</strong>
                    <p class="costDetail">
                        도서 산간 지역으로의 배송 시에는 기본 배송비 외에 3,000원 ~ 7,000원의 추가 배송비가 발생할 수 있습니다. 이는 배송지의 특성에 따라 상이하며, 주문 결제 단계에서 최종 확인하실 수 있습니다.
                    </p>
                </li>
            </ul>
        </div>

        <div class="deliveryNotesSection">
            <h4 class="subHeader">5. 배송 관련 유의사항</h4>
            <ul class="notesList">
                <li class="noteItem">
                    <strong class="noteTitle">배송지 정보의 정확성:</strong>
                    <p class="noteDetail">
                        정확한 배송을 위해 주문 시 주소, 연락처 등 모든 배송 정보를 정확하게 기입해 주시기 바랍니다. 오기재로 인한 오배송 또는 반송 시 발생하는 추가 비용(왕복 배송비 등)은 고객님께서 부담하셔야 합니다.
                    </p>
                </li>
                <li class="noteItem">
                    <strong class="noteTitle">배송지 변경 요청:</strong>
                    <p class="noteDetail">
                        주문 완료 후 배송지 변경은 상품이 출고되기 전까지만 가능합니다. 변경을 원하시면 즉시 고객센터로 연락 주시기 바랍니다. 이미 출고된 상품의 배송지 변경은 불가하며, 이로 인한 추가 비용이 발생할 수 있습니다.
                    </p>
                </li>
                <li class="noteItem">
                    <strong class="noteTitle">수령인 부재 시:</strong>
                    <p class="noteDetail">
                        배송 시 수령인이 부재중일 경우, 택배 기사님이 부재중 안내를 남기거나, 경비실 또는 고객님이 지정하신 안전한 장소에 위탁 배송될 수 있습니다. 장기간 부재로 인한 상품의 반송 시 발생하는 왕복 택배비는 고객님 부담입니다.
                    </p>
                </li>
                <li class="noteItem">
                    <strong class="noteTitle">상품 파손 또는 누락 확인:</strong>
                    <p class="noteDetail">
                        상품 수령 즉시 포장 상태 및 상품의 이상 유무를 확인해 주십시오. 배송 중 파손되었거나 주문하신 상품이 누락된 경우, 수령일로부터 24시간 이내에 관련 사진과 함께 고객센터로 연락 주시면 신속하게 도움을 드리겠습니다.
                    </p>
                </li>
            </ul>
        </div>
    </div>

    <div id="paymentDetails" class="infoBlock paymentInfo">
        <h3 class="blockHeader">결제 안내</h3>
        <p class="blockDescription">
            주식회사 하림은(는) 고객님의 편리하고 안전한 결제를 위해 다양한 결제 수단을 제공하고 있습니다.
        </p>

        <div class="paymentMethodSection">
            <h4 class="subHeader">1. 결제 수단</h4>
            <ul class="methodList">
                <li class="methodItem">
                    <strong class="methodName">신용/체크카드:</strong>
                    <p class="methodDescription">
                        국내에서 발행되는 모든 신용카드(VISA, MasterCard, American Express, JCB 등 국제 브랜드 카드 포함) 및 체크카드로 결제가 가능합니다. 안전한 전자 결제 시스템(PG사)을 통해 암호화된 방식으로 처리되며, 고객님의 카드 정보는 주식회사 하림 서버에 저장되지 않아 안심하고 이용하실 수 있습니다.
                    </p>
                </li>
                <li class="methodItem">
                    <strong class="methodName">무통장 입금 (가상계좌):</strong>
                    <p class="methodDescription">
                        주문 시 발급되는 고객님만의 고유한 가상계좌로 결제 금액을 입금하는 방식입니다. 입금 확인은 실시간으로 이루어지며, 원활한 확인을 위해 주문자명과 입금자명이 반드시 일치해야 합니다. 입금 기한은 주문일로부터 3일 이내이며, 기한 내 미입금 시 주문은 자동으로 취소됩니다.
                        <br>
                        <span class="bankInfo">
                            <strong>예금주:</strong> 주식회사 하림 (주식회사 XXX) <br>
                            <strong>은행:</strong> (예시) 우리은행 <br>
                            <strong>계좌번호:</strong> (예시) 1002-XXX-XXXXXX (주문 시 개별 발급됩니다.)
                        </span>
                    </p>
                </li>
                <li class="methodItem">
                    <strong class="methodName">휴대폰 소액결제:</strong>
                    <p class="methodDescription">
                        휴대폰 번호 인증만으로 간편하게 결제할 수 있는 서비스입니다. 월별 결제 한도가 존재할 수 있으며, 이용하시는 통신사의 정책에 따라 일부 서비스 이용에 제한이 있을 수 있습니다.
                    </p>
                </li>
                <li class="methodItem">
                    <strong class="methodName">간편 결제 서비스 (온라인 페이):</strong>
                    <p class="methodDescription">
                        카카오페이, 네이버페이, 페이코 등 국내 주요 간편 결제 서비스를 통해 더욱 빠르고 편리하게 결제할 수 있습니다. 각 간편 결제 서비스에 등록된 결제 수단을 이용하여 안전하게 결제가 이루어집니다. 각 서비스의 이용 약관 및 정책이 적용됩니다.
                    </p>
                </li>
            </ul>
        </div>

        <div class="paymentSecuritySection">
            <h4 class="subHeader">2. 결제 보안 및 개인정보 보호</h4>
            <p class="securityDescription">
                주식회사 하림은(는) 고객님의 소중한 결제 정보와 개인정보를 보호하기 위해 최첨단 보안 시스템과 암호화 기술을 적용하고 있습니다. 모든 결제 과정은 국제 보안 표준 프로토콜(SSL/TLS)을 준수하며, 고객님의 개인정보는 관련 법규에 따라 엄격하게 관리됩니다. 결제 정보는 저희 서버에 직접 저장되지 않고, 오직 보안이 강화된 전문 결제 대행사를 통해 안전하게 처리됩니다. 고객님의 개인정보는 안전하게 보호되며, 무단 접근으로부터 철저히 보호됩니다.
            </p>
        </div>

        <div class="paymentNotesSection">
            <h4 class="subHeader">3. 결제 유의사항</h4>
            <ul class="notesList">
                <li class="noteItem">
                    <strong class="noteTitle">결제 확인 시간:</strong>
                    <p class="noteDetail">
                        신용카드 및 간편 결제는 실시간으로 결제 확인이 가능합니다. 무통장 입금의 경우, 입금 후 시스템 반영까지 다소 시간이 소요될 수 있습니다. 입금 후 30분 이내에 주문 상태가 '결제 완료'로 변경되지 않을 경우 고객센터로 문의해 주시기 바랍니다.
                    </p>
                </li>
                <li class="noteItem">
                    <strong class="noteTitle">주문 취소 및 환불 절차:</strong>
                    <p class="noteDetail">
                        결제 완료 후 상품이 출고되기 전까지는 주문 취소가 가능합니다. 결제 수단에 따라 환불 처리 기간이 상이할 수 있으며, 자세한 내용은 <span class="policyLink">취소/교환/반품 정책</span>을 참조해 주시기 바랍니다. (이 문구는 정책 안내를 위한 것으로, 실제 링크는 포함하지 않습니다.)
                    </p>
                </li>
                <li class="noteItem">
                    <strong class="noteTitle">결제 오류 발생 시:</strong>
                    <p class="noteDetail">
                        결제 진행 중 오류가 발생할 경우, 인터넷 브라우저를 다시 시작하거나 다른 결제 수단을 이용해 보십시오. 문제가 지속될 경우, 이용하시는 결제 대행사 또는 주식회사 하림 고객센터로 연락 주시면 상세히 안내해 드리겠습니다.
                    </p>
                </li>
            </ul>
        </div>
    </div>

    <div id="generalNotes" class="finalNotes">
        <h3 class="blockHeader">기타 중요 안내</h3>
        <p class="generalText">
            저희 주식회사 하림은(는) 고객님의 만족스러운 쇼핑 경험을 위해 끊임없이 노력하고 있습니다. 위에 안내된 정보는 2025년 07월 15일 기준으로 작성되었으며, 회사 정책 및 외부 환경 변화에 따라 내용이 변경될 수 있습니다. 변경 사항 발생 시에는 웹사이트를 통해 즉시 공지하여 고객님께 불이익이 없도록 최선을 다하겠습니다.
        </p>
        <p class="generalText">
            추가적인 문의사항이나 도움이 필요하시면 언제든지 고객센터(<span class="customerServiceContact">온라인 문의 게시판 또는 전화 상담</span>)로 연락 주십시오. 전문 상담원이 친절하고 신속하게 고객님의 궁금증을 해결해 드리겠습니다.
        </p>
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