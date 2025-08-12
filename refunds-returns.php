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
<div id="returnPolicy" class="policy-wrapper">
    <div id="introduction" class="policy-section-wrap intro-text">
        <p class="policy-paragraph">
            주식회사 하림는 고객님의 만족을 최우선으로 생각하며, 신뢰할 수 있는 쇼핑 경험을 제공하기 위해 최선을 다하고 있습니다. 본 반품 및 교환 정책은 고객님께서 구매하신 상품에 대한 반품, 교환 및 환불 절차를 명확히 안내하고, 관련 법규를 준수하여 공정하고 투명한 거래를 보장하기 위해 마련되었습니다. 고객님의 권리를 보호하고 원활한 서비스를 제공하기 위한 본 정책을 숙지하여 주시기 바랍니다.
        </p>
        <p class="policy-paragraph">
            본 정책은 대한민국 법률, 특히 전자상거래 등에서의 소비자보호에 관한 법률(전자상거래법) 및 개인정보 보호법을 준수합니다. 고객님의 소중한 개인정보는 반품 및 환불 처리를 위해서만 사용되며, 관련 법규에 따라 안전하게 보호됩니다.
        </p>
    </div>

    <div id="generalConditions" class="policy-section-block">
        <h2 class="section-box-heading">1. 반품 및 교환의 일반 조건</h2>
        <div class="content-block">
            <p class="policy-paragraph">
                모든 반품 및 교환 요청은 다음의 일반 조건을 충족해야 합니다.
            </p>
            <ul class="condition-list">
                <li class="list-item">
                    <strong class="item-strong">상품 수령일로부터의 기간:</strong>
                    <ul class="sub-list">
                        <li class="sub-item">
                            단순 변심에 의한 반품 또는 교환은 상품 수령일로부터 7일 이내에 요청해야 합니다.
                        </li>
                        <li class="sub-item">
                            상품의 내용이 표시·광고 내용과 다르거나 계약 내용과 다르게 이행된 경우, 상품 수령일로부터 3개월 이내, 또는 그 사실을 안 날 또는 알 수 있었던 날로부터 30일 이내에 요청할 수 있습니다.
                        </li>
                    </ul>
                </li>
                <li class="list-item">
                    <strong class="item-strong">상품의 상태:</strong>
                    <p class="policy-paragraph">
                        반품 또는 교환을 원하는 상품은 다음 조건을 충족해야 합니다.
                    </p>
                    <ul class="sub-list">
                        <li class="sub-item">
                            상품의 포장 및 구성품이 훼손되지 않고, 원래 상태를 유지하고 있어야 합니다. (예: 택, 라벨, 비닐 포장 등)
                        </li>
                        <li class="sub-item">
                            상품을 사용하거나 착용하지 않아 재판매가 가능한 상태여야 합니다. (예: 의류, 신발 등은 오염, 손상, 세탁 흔적이 없어야 함)
                        </li>
                        <li class="sub-item">
                            사은품이 제공된 경우, 사은품 또한 함께 반납되어야 합니다.
                        </li>
                    </ul>
                </li>
                <li class="list-item">
                    <strong class="item-strong">구매 증빙:</strong>
                    <p class="policy-paragraph">
                        모든 반품 및 교환 요청 시에는 구매 내역을 확인할 수 있는 주문 번호 또는 영수증 등의 증빙 자료가 필요합니다.
                    </p>
                </li>
            </ul>
        </div>
    </div>

    <div id="returnReasons" class="policy-section-wrap">
        <h2 class="section-wrap-heading">2. 반품 및 교환 사유에 따른 절차 및 비용</h2>

        <div id="defectiveOrWrong" class="content-block">
            <h3 class="sub-heading">2.1. 상품 불량, 파손 또는 오배송의 경우</h3>
            <p class="policy-paragraph">
                수령하신 상품이 주문 내역과 다르거나, 배송 중 파손되었거나, 명백한 하자가 있는 경우, 모든 배송비는 주식회사 하림가 부담합니다.
            </p>
            <ul class="condition-list">
                <li class="list-item">
                    <strong class="item-strong">신고 기한:</strong>
                    <p class="policy-paragraph">
                        상품 수령 즉시 상품의 상태를 확인하시고, 불량, 파손 또는 오배송 사실을 발견하신 경우 가능한 한 빨리 고객센터로 연락하여 주십시오. (위의 일반 조건의 기간 준수)
                    </p>
                </li>
                <li class="list-item">
                    <strong class="item-strong">증빙 자료:</strong>
                    <p class="policy-paragraph">
                        문제가 있는 부분에 대한 명확한 사진 또는 동영상 등의 증빙 자료를 요청할 수 있습니다. 이는 신속한 문제 해결과 책임 소재 확인에 도움이 됩니다.
                    </p>
                </li>
                <li class="list-item">
                    <strong class="item-strong">처리 방법:</strong>
                    <p class="policy-paragraph">
                        확인 후, 고객님의 요청에 따라 동일 상품으로의 교환 또는 전액 환불을 진행해 드립니다. 재고 부족 등으로 교환이 어려운 경우 환불 처리됩니다.
                    </p>
                </li>
            </ul>
        </div>

        <div id="changeOfMind" class="content-block">
            <h3 class="sub-heading">2.2. 단순 변심에 의한 반품 또는 교환의 경우</h3>
            <p class="policy-paragraph">
                고객님의 단순 변심(색상, 사이즈 변경 등)으로 인한 반품 또는 교환의 경우, 상품 회수 및 재배송에 발생하는 왕복 배송비는 고객님께서 부담하셔야 합니다.
            </p>
            <ul class="condition-list">
                <li class="list-item">
                    <strong class="item-strong">요청 기한:</strong>
                    <p class="policy-paragraph">
                        상품 수령일로부터 7일 이내에 고객센터를 통해 반품 또는 교환 의사를 밝혀주셔야 합니다.
                    </p>
                </li>
                <li class="list-item">
                    <strong class="item-strong">상품 상태:</strong>
                    <p class="policy-paragraph">
                        상품은 재판매가 가능한 상태여야 하며, 위의 '1. 반품 및 교환의 일반 조건'을 충족해야 합니다.
                    </p>
                </li>
                <li class="list-item">
                    <strong class="item-strong">배송비 정산:</strong>
                    <p class="policy-paragraph">
                        <ul class="sub-list">
                            <li class="sub-item">
                                초기 배송 시 무료 배송 혜택을 받으셨더라도, 단순 변심으로 인한 반품 시에는 초기 배송비와 반품 배송비를 포함한 왕복 배송비가 부과될 수 있습니다.
                            </li>
                            <li class="sub-item">
                                교환 시에는 교환 상품의 재배송 비용과 반품 상품의 회수 비용이 발생할 수 있습니다.
                            </li>
                            <li class="sub-item">
                                배송비는 환불 금액에서 차감되거나, 별도로 입금 요청될 수 있습니다.
                            </li>
                        </ul>
                    </p>
                </li>
            </ul>
        </div>
    </div>

    <div id="nonReturnable" class="policy-section-container">
        <h2 class="section-container-heading">3. 반품 및 교환이 불가능한 경우</h2>
        <p class="policy-paragraph">
            다음의 경우에는 반품 및 교환이 제한될 수 있습니다. 이는 전자상거래법에 명시된 소비자 철회권 제한 사유를 포함합니다.
        </p>
        <ul class="condition-list">
            <li class="list-item">
                <strong class="item-strong">고객의 책임으로 상품이 멸실 또는 훼손된 경우:</strong>
                <p class="policy-paragraph">
                    다만, 상품의 내용을 확인하기 위하여 포장 등을 훼손한 경우는 제외됩니다.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">고객의 사용 또는 일부 소비로 상품의 가치가 현저히 감소한 경우:</strong>
                <p class="policy-paragraph">
                    예: 의류, 신발, 가전제품 등의 사용 흔적, 식품 섭취 등.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">시간의 경과에 의하여 재판매가 곤란할 정도로 상품의 가치가 현저히 감소한 경우:</strong>
                <p class="policy-paragraph">
                    예: 신선식품, 유통기한이 짧은 상품 등.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">복제가 가능한 상품의 포장을 훼손한 경우:</strong>
                <p class="policy-paragraph">
                    예: 음반, 영상물, 소프트웨어, 도서 등.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">개별 주문 생산되는 상품 등 판매자에게 회복할 수 없는 중대한 피해가 예상되는 경우:</strong>
                <p class="policy-paragraph">
                    예: 맞춤 제작 상품, 수제화, 주문 제작 가구 등.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">위생상 문제로 재판매가 어려운 상품:</strong>
                <p class="policy-paragraph">
                    예: 속옷, 양말, 수영복, 화장품, 렌즈 등 개봉 시 상품 가치가 현저히 감소하는 상품.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">명시적으로 반품 불가 고지가 된 상품:</strong>
                <p class="policy-paragraph">
                    세일 상품, 특가 상품 등 판매 시점에 미리 반품 및 교환 불가임을 명시한 경우.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">기타 전자상거래법 등 관련 법령에 따라 청약철회가 제한되는 경우.</strong>
            </li>
        </ul>
    </div>

    <div id="refundProcess" class="policy-section-container">
        <h2 class="section-container-heading">4. 환불 절차 및 방법</h2>
        <p class="policy-paragraph">
            반품된 상품의 검수 및 승인이 완료되면, 환불 절차가 진행됩니다.
        </p>
        <ul class="condition-list">
            <li class="list-item">
                <strong class="item-strong">환불 시점:</strong>
                <p class="policy-paragraph">
                    반품된 상품이 주식회사 하림에 도착하여 상품의 상태를 확인한 날로부터 3영업일 이내에 환불 처리가 완료됩니다. 단, 신용카드 결제 취소의 경우 카드사 정책에 따라 영업일 기준 3~7일 소요될 수 있습니다.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">환불 방법:</strong>
                <ul class="sub-list">
                    <li class="sub-item">
                        <strong class="item-strong">신용카드 결제:</strong>
                        <p class="policy-paragraph">
                            카드 승인 취소를 통해 결제 금액이 환불됩니다.
                        </p>
                    </li>
                    <li class="sub-item">
                        <strong class="item-strong">계좌이체/무통장 입금:</strong>
                        <p class="policy-paragraph">
                            고객님께서 지정하신 계좌로 현금 환불됩니다. 이 경우, 환불 처리를 위해 고객님의 은행명, 계좌번호, 예금주 정보를 요청할 수 있습니다.
                        </p>
                    </li>
                    <li class="sub-item">
                        <strong class="item-strong">기타 결제 수단:</strong>
                        <p class="policy-paragraph">
                            네이버페이, 카카오페이 등 간편결제 수단으로 결제하신 경우, 해당 결제 시스템을 통해 환불 처리됩니다. 각 결제사의 정책에 따라 환불 완료까지 시일이 소요될 수 있습니다.
                        </p>
                    </li>
                </ul>
            </li>
            <li class="list-item">
                <strong class="item-strong">개인정보 보호:</strong>
                <p class="policy-paragraph">
                    환불을 위해 수집되는 은행 계좌 정보 등 고객님의 개인정보는 오직 환불 처리 목적으로만 사용되며, 개인정보 보호법 및 관련 법규에 따라 안전하게 관리되고 목적 달성 후 즉시 파기됩니다. 주식회사 하림는 고객님의 개인정보 보호를 위해 최선을 다합니다.
                </p>
            </li>
        </ul>
    </div>

    <div id="exchangeProcess" class="policy-section-block">
        <h2 class="section-block-heading">5. 교환 절차</h2>
        <p class="policy-paragraph">
            교환을 원하시는 경우, 다음 절차에 따라 진행됩니다.
        </p>
        <ul class="condition-list">
            <li class="list-item">
                <strong class="item-strong">교환 요청:</strong>
                <p class="policy-paragraph">
                    고객센터를 통해 교환을 요청하시고, 교환하시려는 상품과 교환받으실 상품 정보를 알려주십시오.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">상품 회수 및 재고 확인:</strong>
                <p class="policy-paragraph">
                    반품 상품이 회수되어 검수 완료된 후, 교환하시려는 상품의 재고 여부를 확인합니다.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">차액 발생 시:</strong>
                <p class="policy-paragraph">
                    교환 상품의 가격이 기존 상품과 다른 경우, 차액이 발생할 수 있으며, 이 경우 추가 결제 또는 환불 절차가 필요합니다.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">재배송:</strong>
                <p class="policy-paragraph">
                    재고 확인 및 차액 정산이 완료되면, 교환 상품이 배송됩니다.
                </p>
            </li>
        </ul>
    </div>

    <div id="howToInitiate" class="policy-section-wrap">
        <h2 class="section-block-heading">6. 반품 및 교환 신청 방법</h2>
        <p class="policy-paragraph">
            반품 또는 교환을 원하시는 고객님께서는 다음 방법 중 하나를 이용하여 신청해 주시기 바랍니다.
        </p>
        <ul class="condition-list">
            <li class="list-item">
                <strong class="item-strong">고객센터 문의:</strong>
                <p class="policy-paragraph">
                    가장 빠르고 정확한 처리를 위해 주식회사 하림 고객센터로 전화 또는 1:1 문의 게시판을 통해 연락 주시기 바랍니다.
                    <br/>
                    <span class="contact-info">고객센터 운영 시간: 평일 09:00 ~ 18:00 (주말 및 공휴일 휴무)</span>
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">온라인 마이페이지 신청:</strong>
                <p class="policy-paragraph">
                    주식회사 하림 웹사이트의 '마이페이지' &gt; '주문 내역'에서 해당 주문 건에 대한 반품/교환 신청 기능을 이용하실 수 있습니다. (로그인 필요)
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">필수 정보:</strong>
                <p class="policy-paragraph">
                    신청 시에는 주문 번호, 상품명, 반품/교환 사유, 연락처 등을 명확하게 기재해 주셔야 신속한 처리가 가능합니다.
                </p>
            </li>
        </ul>
    </div>

    <div id="importantNotes" class="policy-section-box">
        <h2 class="section-block-heading">7. 기타 유의사항</h2>
        <ul class="condition-list">
            <li class="list-item">
                <strong class="item-strong">판매자 협의:</strong>
                <p class="policy-paragraph">
                    반품 및 교환은 반드시 주식회사 하림 고객센터와의 사전 협의를 통해 진행되어야 합니다. 사전 협의 없이 임의로 상품을 반송하실 경우, 반품 처리가 지연되거나 반송될 수 있습니다.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">배송 중 손실/파손:</strong>
                <p class="policy-paragraph">
                    반품 또는 교환을 위해 고객님께서 상품을 발송하는 과정에서 발생하는 손실이나 파손에 대한 책임은 고객님께 있습니다. 안전하게 포장하여 보내주시기 바랍니다.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">정책 변경:</strong>
                <p class="policy-paragraph">
                    본 반품 및 교환 정책은 관련 법규의 변경 또는 회사의 서비스 정책 변경에 따라 예고 없이 변경될 수 있습니다. 변경된 정책은 주식회사 하림 웹사이트에 게시된 시점부터 효력이 발생합니다.
                </p>
            </li>
            <li class="list-item">
                <strong class="item-strong">분쟁 해결:</strong>
                <p class="policy-paragraph">
                    본 정책에 명시되지 않은 사항이나 분쟁 발생 시, 전자상거래법 등 관련 법규 및 공정거래위원회의 소비자 분쟁 해결 기준에 따릅니다.
                </p>
            </li>
        </ul>
    </div>

    <div id="contactInfo" class="policy-section-box">
        <h2 class="section-box-heading">8. 문의</h2>
        <p class="policy-paragraph">
            본 반품 및 교환 정책에 대해 궁금한 점이 있으시면 언제든지 주식회사 하림 고객센터로 문의하여 주십시오.
        </p>
        <p class="policy-paragraph">
            <strong class="contact-label">고객센터:</strong> [고객센터 전화번호]
        </p>
        <p class="policy-paragraph">
            <strong class="contact-label">이메일:</strong> [고객센터 이메일 주소]
        </p>
    </div>

    <div id="policyDate" class="policy-section-wrap">
        <p class="policy-paragraph">
            본 정책은 2025년 07월 12일부터 시행됩니다.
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