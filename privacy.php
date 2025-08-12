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
<div class="policy-container" id="privacy-policy">
  <div class="policy-section-wrap" id="introduction">
    <h2 class="section-box-heading">개인정보 처리방침</h2>
    <p class="section-block-text">
      본 개인정보 처리방침은 주식회사 하림(이하 "회사")에서 제공하는 모든 인터넷 쇼핑몰 서비스(이하 "서비스") 이용과 관련하여 이용자의 개인정보 보호 및 권익 증진을 위한 기본 방침을 규정한 것입니다. 본 방침은 정보통신망 이용촉진 및 정보보호 등에 관한 법률, 개인정보 보호법 등 국내 관련 법령의 요구사항을 충실히 반영하여 작성되었으며, 회사는 이용자의 개인정보를 안전하게 처리하고 보호하기 위하여 최선의 노력을 다하고자 합니다.
    </p>
    <p class="section-box-text">
      본 방침은 2025년 07월 12일부터 시행되며, 회사는 법령의 변경, 정책의 변경, 또는 내부 운영상의 필요에 따라 본 방침의 내용 일부분을 수정할 수 있습니다. 수정된 내용은 회사가 제공하는 서비스 화면 또는 공지사항을 통해 사전에 공지하며, 이용자는 변경된 내용을 반드시 주기적으로 확인하시기 바랍니다.
    </p>
  </div>

  <div class="policy-section-block" id="collecting-information">
    <h2 class="section-wrap-heading">수집하는 개인정보 항목 및 수집 방법</h2>
    <p class="section-container-text">
      회사는 원활한 서비스 제공 및 고객 맞춤형 서비스 향상을 위해 이용자로부터 다음과 같은 개인정보를 수집할 수 있습니다.
    </p>
    <ul class="info-list">
      <li class="list-item">이름, 주민등록번호 및 선택적 기재사항</li>
      <li class="list-item">연락처(휴대전화 번호, 이메일 주소 등)</li>
      <li class="list-item">배송지 주소 및 주문 관련 정보</li>
      <li class="list-item">결제 정보(카드 정보, 은행 계좌 정보 등)</li>
      <li class="list-item">서비스 이용 기록, 접속 로그, 쿠키 정보(자세한 내용은 하단의 ‘쿠키 정책’ 참조)</li>
      <li class="list-item">기타 서비스 이용 과정에서 발생하는 정보(상품 관심도, 구매 이력 등)</li>
    </ul>
    <p class="section-box-text">
      개인정보는 이용자의 동의 하에, 웹사이트, 모바일 애플리케이션, 전화, 이메일, 협력 업체를 통한 고객 상담 등 다양한 경로로 수집됩니다. 회사는 수집된 정보를 목적 외의 용도로 사용하거나 제3자에게 제공하지 않습니다.
    </p>
  </div>

  <div class="policy-section-container" id="purpose-of-collection">
    <h2 class="section-box-heading">개인정보 수집 및 이용 목적</h2>
    <p class="section-block-text">
      회사는 수집된 개인정보를 다음의 목적을 위해 활용합니다.
    </p>
    <ul class="purpose-list">
      <li class="list-item">서비스 제공 및 이행: 주문한 상품의 배송, 결제 처리, 교환 및 환불 등 서비스의 원활한 제공</li>
      <li class="list-item">고객 관리: 회원 식별, 불만 처리, 문의 응대, 고객 맞춤형 프로모션 및 이벤트 안내</li>
      <li class="list-item">신규 서비스 개발 및 마케팅: 서비스 개선 및 신규 서비스 개발, 맞춤형 콘텐츠 및 광고 제공</li>
      <li class="list-item">법적 의무 준수: 관련 법령에 따른 기록 보존, 분쟁 해결 및 법적 대응</li>
    </ul>
    <p class="section-block-text">
      회사는 개인의 사전 동의 없이 본 목적 이외의 용도로 이용자의 개인정보를 처리하지 않으며, 개인정보의 처리 목적이 변경될 경우에는 사전에 고지하거나 동의를 다시 받는 절차를 진행합니다.
    </p>
  </div>

  <div class="policy-section-block" id="third-party-provision">
    <h2 class="section-box-heading">개인정보 제3자 제공 및 위탁</h2>
    <p class="section-wrap-text">
      회사는 이용자의 개인정보를 원칙적으로 외부에 제공하지 않습니다. 다만, 아래와 같은 경우에는 예외적으로 개인정보를 제3자에게 제공할 수 있습니다.
    </p>
    <ul class="provision-list">
      <li class="list-item">이용자가 사전에 동의한 경우</li>
      <li class="list-item">법령의 규정에 의거하거나, 수사 목적으로 법령에 정해진 절차와 방법에 따라 수사 기관의 요청이 있는 경우</li>
      <li class="list-item">통계작성, 학술연구 또는 시장 조사를 위하여 필요한 경우로서 특정 개인을 식별할 수 없는 형태로 제공되는 경우</li>
    </ul>
    <p class="section-box-text">
      또한, 회사는 원활한 서비스 제공 및 업무 효율성을 위해 개인정보 처리의 전부 또는 일부를 외부 전문 업체(예: 물류, 결제 처리 등)에 위탁할 수 있으며, 이 경우 위탁 업체가 개인정보 보호 관련 법령 및 본 방침에 따라 안전하게 개인정보를 처리하도록 필요한 사항을 관리·감독합니다.
    </p>
  </div>

  <div class="policy-section-container" id="data-retention-and-deletion">
    <h2 class="section-container-heading">개인정보의 보유 및 파기</h2>
    <p class="section-box-text">
      회사는 개인정보 수집 및 이용 목적이 달성된 후에는 해당 정보를 지체 없이 파기합니다. 다만, 관련 법령에 따라 보존이 필요한 경우 회사 내부 방침 및 법정 보존 기간에 따라 일정 기간 보관됩니다.
    </p>
    <ul class="retention-list">
      <li class="list-item">계약 또는 청약철회 등에 관한 기록: 5년</li>
      <li class="list-item">대금 결제 및 재화 등의 공급에 관한 기록: 5년</li>
      <li class="list-item">소비자 불만 또는 분쟁처리에 관한 기록: 3년</li>
    </ul>
    <p class="section-wrap-text">
      이용자는 언제든지 본인의 개인정보에 대해 열람, 정정, 삭제, 처리 정지 등의 권리를 행사할 수 있으며, 본 요청은 admin-주식회사-하림@mail.kr 또는 고객센터(82317721866)를 통해 신청하실 수 있습니다. 단, 법령 및 내부 방침에 의해 보존이 필요한 정보의 경우 해당 기간 동안은 삭제가 제한될 수 있습니다.
    </p>
  </div>

  <div class="policy-section-container" id="data-security">
    <h2 class="section-container-heading">개인정보의 안전성 확보 조치</h2>
    <p class="section-wrap-text">
      회사는 개인정보의 안전한 관리를 위해 다음과 같은 기술적, 관리적, 물리적 조치를 취하고 있습니다.
    </p>
    <ul class="security-list">
      <li class="list-item">암호화: 개인정보 보관 시 암호화 기술을 적용하여 외부 유출 및 위변조를 방지합니다.</li>
      <li class="list-item">접근 통제: 개인정보에 대한 접근 권한을 최소화하고, 접근 기록을 관리하여 무단 접근을 방지합니다.</li>
      <li class="list-item">보안 업데이트: 보안 취약점 분석 및 정기 점검을 수행하며, 최신 보안 솔루션을 적용합니다.</li>
      <li class="list-item">물리적 보안: 개인정보가 저장되는 서버 및 시설에 대한 접근 통제와 방범 시스템을 운영합니다.</li>
    </ul>
    <p class="section-container-text">
      이러한 조치는 운영 환경, 기술 발전 및 외부 위협 등의 변화에 따라 지속적으로 개선되고 있으며, 이용자 개인정보의 안전을 보장하기 위한 회사의 노력의 일환입니다.
    </p>
  </div>

  <div class="policy-section-container" id="cookies-policy">
    <h2 class="section-block-heading">쿠키(쿠키) 및 유사 기술의 사용</h2>
    <p class="section-container-text">
      회사는 이용자의 서비스 이용 편의 증진, 맞춤형 서비스 제공, 통계 분석 등의 목적으로 쿠키 및 유사 기술(예: 웹 비콘, 세션 스토리지)을 사용합니다.
    </p>
    <p class="section-container-text">
      쿠키는 웹 브라우저를 통해 이용자의 컴퓨터에 저장되는 소규모 텍스트 파일로, 이용자의 접속 상태, 이용 기록, 선호도 등을 저장하여 보다 개인화된 서비스를 제공하는데 활용됩니다. 이용자는 브라우저 설정을 통하여 쿠키 저장 여부 및 저장된 쿠키의 삭제를 선택할 수 있으나, 이 경우 일부 서비스 이용에 제한이 있을 수 있습니다.
    </p>
  </div>

  <div class="policy-section-wrap" id="user-rights">
    <h2 class="section-wrap-heading">이용자의 권리 및 행사 방법</h2>
    <p class="section-wrap-text">
      이용자는 언제든지 자신의 개인정보에 대해 다음과 같은 권리를 행사할 수 있습니다.
    </p>
    <ul class="rights-list">
      <li class="list-item">열람 요구: 회사는 이용자가 등록한 개인정보를 확인할 수 있도록 조치합니다.</li>
      <li class="list-item">정정 요구: 부정확하거나 변경된 개인정보에 대해서는 정정을 요청할 수 있습니다.</li>
      <li class="list-item">삭제 요구: 개인정보의 보유 기간 만료, 목적 외 사용 등의 사유가 있을 경우 삭제를 요청할 수 있습니다.</li>
      <li class="list-item">처리 정지 요구: 개인정보의 처리 및 이용에 대해 일시적 중단 또는 거부를 요구할 수 있습니다.</li>
      <li class="list-item">동의 철회: 개인정보 제공에 대한 동의를 철회하는 경우, 이후의 개인정보 처리에 영향을 줄 수 있음을 안내받습니다.</li>
    </ul>
    <p class="section-container-text">
      이러한 권리 행사는 admin-주식회사-하림@mail.kr 또는 고객센터(82317721866), 그리고 회사 본사 주소(전라북도 익산시 망성면 황등남로 496)로 문의하시면 지체 없이 처리해 드립니다. 단, 관련 법령에 의해 제한되는 경우에는 예외가 적용될 수 있습니다.
    </p>
  </div>

  <div class="policy-section-container" id="policy-amendment">
    <h2 class="section-container-heading">개인정보 처리방침의 변경</h2>
    <p class="section-wrap-text">
      회사는 개인정보 보호 및 관련 법령의 변경, 기술 발전, 서비스 개선 등을 반영하기 위하여 본 개인정보 처리방침을 변경할 수 있습니다. 변경된 내용은 시행 7일 전부터 사이트 공지사항 또는 개별 통지를 통해 안내드리며, 변경된 방침은 공지된 시행일로부터 적용됩니다.
    </p>
    <p class="section-box-text">
      이용자는 정기적으로 본 처리방침의 변경 내용을 확인함으로써 변경 사항에 대해 숙지하여 주시기 바랍니다. 변경사항이 있는 경우 계속해서 서비스 이용 시 동의한 것으로 간주됩니다.
    </p>
  </div>

  <div class="policy-section-block" id="minors">
    <h2 class="section-block-heading">미성년자의 개인정보 보호</h2>
    <p class="section-block-text">
      회사는 미성년자의 개인정보 보호에 각별한 주의를 기울이고 있으며, 관련 법령에 따라 미성년자의 개인정보 수집 및 이용에 있어 법정 대리인의 동의를 필수적으로 받습니다. 미성년자로 확인되는 이용자가 서비스를 이용할 경우, 반드시 부모님 또는 보호자의 동의를 얻은 후에 이용할 수 있도록 조치하고 있습니다.
    </p>
  </div>

  <div class="policy-section-container" id="external-links">
    <h2 class="section-block-heading">외부 서비스 및 제휴사의 개인정보 처리방침</h2>
    <p class="section-container-text">
      회사의 서비스 내에서 제3자(협력업체, 결제 대행업체, 배송업체 등)가 운영하는 서비스를 이용하실 경우, 해당 업체의 개인정보 처리방침에 따라 별도로 개인정보가 처리될 수 있습니다. 이에 대해 회사는 어떠한 책임도 지지 않으므로, 이용자는 해당 서비스 이용 전에 반드시 각 제3자의 개인정보 처리방침을 확인하시기 바랍니다.
    </p>
  </div>

  <div class="policy-section-box" id="contact">
    <h2 class="section-container-heading">개인정보 보호 관련 문의</h2>
    <p class="section-wrap-text">
      본 개인정보 처리방침에서 다루지 않은 사항이나 개인정보 보호와 관련한 문의, 의견, 불만이 있으실 경우 아래의 연락처를 통해 문의해 주시기 바랍니다.
    </p>
    <ul class="contact-list">
      <li class="contact-item">회사명: 주식회사 하림</li>
      <li class="contact-item">이메일: admin-주식회사-하림@mail.kr</li>
      <li class="contact-item">전화번호: 82317721866</li>
      <li class="contact-item">주소: 전라북도 익산시 망성면 황등남로 496</li>
    </ul>
    <p class="section-box-text">
      회사는 접수된 문의에 대해 신속하고 성실하게 답변할 것을 약속드리며, 이용자의 문의사항은 내부 검토 후 개인정보 처리방침 개선에 반영할 예정입니다.
    </p>
  </div>

  <div class="policy-section-box" id="legal-compliance">
    <h2 class="section-wrap-heading">관련 법령 및 기준 준수</h2>
    <p class="section-container-text">
      회사는 대한민국 내 개인정보 보호에 관한 법령 및 정보통신망 이용촉진 및 정보보호 등에 관한 법률, 그리고 기타 관련 법령의 규정을 준수합니다. 이와 더불어, 최신의 개인정보 보호를 위한 가이드라인과 표준을 지속적으로 업데이트하며, 국제적 개인정보 보호 기준과 모범 사례를 참고하여 이용자의 개인정보 보호에 만전을 기하고 있습니다.
    </p>
    <p class="section-box-text">
      모든 개인정보 처리 활동은 관련 법령의 규정에 부합되도록 이루어지며, 개인정보가 유출, 도난, 변조되지 않도록 엄격한 내부 관리 체계를 운영하고 있습니다.
    </p>
  </div>

  <div class="policy-section-wrap" id="final-notice">
    <h2 class="section-wrap-heading">최종 고지</h2>
    <p class="section-container-text">
      이용자는 본 개인정보 처리방침에 동의함으로써 회사가 제공하는 서비스를 이용할 수 있으며, 서비스 이용 시 발생하는 모든 개인정보 처리 행위에 대해 본 방침이 적용됨을 확인하실 수 있습니다. 회사는 이용자의 개인정보 보호와 관련하여 발생할 수 있는 모든 문제에 대해 신속히 대응할 것을 약속드리며, 개인정보 보호를 최우선 과제로 삼아 앞으로도 지속적인 개선과 업데이트를 진행할 것입니다.
    </p>
    <p class="section-block-text">
      본 방침의 내용에 대해 추가적인 문의가 있으시면 언제든지 고객센터를 통해 문의해 주시기 바랍니다.
    </p>
  </div>

  <div class="policy-section-block" id="disclaimer">
    <h2 class="section-wrap-heading">면책 조항</h2>
    <p class="section-box-text">
      회사는 서비스 제공 과정에서 발생할 수 있는 개인정보 관련 사고에 대해 최선의 예방 조치를 시행하고 있으나, 천재지변, 불가항력적 사유 또는 이용자의 부주의 등 회사 통제를 벗어난 사유로 인한 개인정보 유출 및 훼손에 대하여 책임을 지지 않습니다. 또한, 운영 중 발생할 수 있는 제3자 웹사이트 링크 또는 외부 서비스의 개인정보 처리 방침에 대해서도 회사는 어떠한 법적 책임을 부담하지 않습니다.
    </p>
    <p class="section-box-text">
      이용자가 서비스를 이용하는 과정에서 발생할 수 있는 모든 위험은 이용자 본인에게 있으며, 회사는 신뢰할 수 있는 정보 제공을 위해 최선의 노력을 다하지만, 최종 이용자의 책임 하에 서비스를 이용하시기 바랍니다.
    </p>
  </div>
  
  <div class="policy-section-wrap" id="conclusion">
    <h2 class="section-block-heading">마무리 및 동의</h2>
    <p class="section-container-text">
      본 개인정보 처리방침에 기재된 바와 같이, 회사는 이용자의 개인정보를 법령에 따라 안전하게 관리하며, 이를 보호하기 위한 다양한 기술적·관리적 조치를 이행 중입니다. 이용자는 본 방침에 포함된 개인정보 수집, 이용, 보관, 제공, 삭제 및 기타 처리 사항에 대해 충분히 이해하였으며, 회사가 이러한 사항을 처리하는 데 동의하는 것으로 간주됩니다.
    </p>
    <p class="section-box-text">
      본 방침에 동의하지 않으실 경우, 서비스 이용이 제한될 수 있으므로, 반드시 내용을 충분히 읽고 이해한 후 이용해 주시기 바랍니다.
    </p>
    <p class="section-box-text">
      감사합니다.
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