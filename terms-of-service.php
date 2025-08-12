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
<div class="termsContainer" id="mainTermsContent">
    <div class="introSection" id="termsIntro">
        <p class="introText">
            이 약관은 주식회사 하림(이하 "회사"라 함)가 운영하는 웹사이트(이하 "서비스"라 함)에서 제공하는 모든 서비스의 이용과 관련하여 회사와 회원 간의 권리, 의무 및 책임사항, 기타 필요한 사항을 규정함을 목적으로 합니다. 본 서비스에 접속하거나 이용함으로써 귀하는 이 약관에 명시된 모든 조항에 동의하는 것으로 간주됩니다. 만약 이 약관의 내용에 동의하지 않는 경우, 본 서비스의 이용을 중단해야 합니다.
        </p>
        <p class="introNote">
            회사는 이 약관의 내용을 귀하가 쉽게 확인할 수 있도록 서비스 웹사이트 초기 화면에 게시합니다. 약관은 수시로 변경될 수 있으며, 변경된 약관은 웹사이트에 게시됨으로써 효력이 발생합니다. 변경된 약관에 동의하지 않는 경우, 서비스 이용을 중단하고 회원 탈퇴를 요청할 수 있습니다.
        </p>
    </div>

    <div class="termsBlock" id="definitionsSection">
        <h2 class="blockTitle">제1조 (정의)</h2>
        <div class="definitionList">
            <p class="definitionItem">
                <span class="termName">1. "서비스"</span>라 함은 주식회사 하림가 웹사이트를 통해 제공하는 모든 형태의 온라인 서비스를 의미합니다. 이는 정보 제공, 게시물 등록, 기타 부수적인 서비스를 포함합니다.
            </p>
            <p class="definitionItem">
                <span class="termName">2. "회원"</span>이라 함은 본 약관에 따라 회사와 이용계약을 체결하고 회사가 제공하는 서비스를 이용하는 자를 의미합니다. 회원은 개인 또는 법인이 될 수 있습니다.
            </p>
            <p class="definitionItem">
                <span class="termName">3. "웹사이트"</span>라 함은 회사가 서비스를 제공하기 위하여 컴퓨터 등 정보통신설비를 이용하여 설정한 가상의 영업장 또는 회사가 운영하는 웹사이트 및 모바일 애플리케이션 등 모든 온라인 플랫폼을 의미합니다.
            </p>
            <p class="definitionItem">
                <span class="termName">4. "게시물"</span>이라 함은 회원이 서비스를 이용함에 있어 서비스상에 게시한 부호, 문자, 음성, 음향, 이미지, 영상 등 형태의 글, 사진, 동영상 및 각종 파일과 링크 등을 의미합니다.
            </p>
            <p class="definitionItem">
                <span class="termName">5. "이용자"</span>라 함은 웹사이트에 접속하여 본 약관에 따라 회사가 제공하는 서비스를 이용하는 회원 및 비회원을 모두 포함합니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="amendmentSection">
        <h2 class="blockTitle">제2조 (약관의 효력 및 변경)</h2>
        <div class="contentParagraph">
            <p>
                1. 이 약관은 서비스를 이용하고자 하는 모든 이용자에 대하여 그 효력을 발생합니다. 약관의 내용은 회사의 웹사이트에 게시하거나 기타의 방법으로 이용자에게 공지함으로써 효력이 발생합니다.
            </p>
            <p>
                2. 회사는 「전자상거래 등에서의 소비자보호에 관한 법률」, 「약관의 규제에 관한 법률」, 「정보통신망 이용촉진 및 정보보호 등에 관한 법률」 등 관련 법령을 위배하지 않는 범위에서 이 약관을 개정할 수 있습니다.
            </p>
            <p>
                3. 회사가 약관을 개정할 경우에는 적용일자 및 개정사유를 명시하여 현행 약관과 함께 웹사이트 초기 화면에 그 적용일자 7일 전부터 적용일자 전일까지 공지합니다. 다만, 회원에게 불리하게 약관 내용을 변경하는 경우에는 최소 30일 이상의 사전 유예기간을 두고 공지합니다.
            </p>
            <p>
                4. 회사가 전항에 따라 개정 약관을 공지하면서 회원에게 일정 기간 내에 의사표시를 하지 않으면 약관 변경에 동의한 것으로 본다는 뜻을 명확하게 고지하였음에도 불구하고 회원이 명시적으로 거부의 의사표시를 하지 아니한 경우, 회원이 개정 약관에 동의한 것으로 봅니다.
            </p>
            <p>
                5. 회원이 개정 약관의 적용에 동의하지 않는 경우 회사는 개정 약관의 내용을 적용할 수 없으며, 이 경우 회원은 이용계약을 해지할 수 있습니다. 다만, 기존 약관을 적용할 수 없는 특별한 사정이 있는 경우에는 회사는 이용계약을 해지할 수 있습니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="membershipSection">
        <h2 class="blockTitle">제3조 (회원 가입 및 탈퇴)</h2>
        <div class="contentParagraph">
            <p>
                1. 회원이 되고자 하는 자는 회사가 정한 가입 양식에 따라 회원 정보를 기입한 후 이 약관에 동의한다는 의사표시를 함으로써 회원 가입을 신청합니다.
            </p>
            <p>
                2. 회사는 제1항과 같이 회원으로 가입할 것을 신청한 이용자 중 다음 각 호에 해당하지 않는 한 회원으로 등록합니다.
            </p>
            <ul class="subList">
                <li>가. 가입 신청자가 이 약관에 의하여 이전에 회원 자격을 상실한 적이 있는 경우. 다만, 회사의 회원 재가입 승낙을 얻은 경우에는 예외로 합니다.</li>
                <li>나. 등록 내용에 허위, 기재 누락, 오기가 있는 경우.</li>
                <li>다. 기타 회원으로 등록하는 것이 회사의 기술상 현저히 지장이 있다고 판단되는 경우.</li>
                <li>라. 「정보통신망 이용촉진 및 정보보호 등에 관한 법률」 등 관련 법령에 위배되거나 사회의 안녕과 질서 또는 미풍양속을 저해할 목적으로 신청한 경우.</li>
            </ul>
            <p>
                3. 회원 가입 계약의 성립 시기는 회사의 승낙이 회원에게 도달한 시점으로 합니다.
            </p>
            <p>
                4. 회원은 회원 가입 시 등록한 사항에 변경이 있는 경우, 즉시 전자우편이나 기타 방법으로 회사에 대하여 그 변경 사항을 알려야 합니다. 변경 사항을 회사에 알리지 않아 발생하는 불이익에 대하여 회사는 책임지지 않습니다.
            </p>
            <p>
                5. 회원은 언제든지 회사에 탈퇴를 요청할 수 있으며, 회사는 즉시 회원 탈퇴를 처리합니다. 다만, 탈퇴 시 회원의 게시물 등 일부 정보는 관련 법령 및 회사의 개인정보처리방침에 따라 일정 기간 보관될 수 있습니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="serviceUsageSection">
        <h2 class="blockTitle">제4조 (서비스 이용 및 제한)</h2>
        <div class="contentParagraph">
            <p>
                1. 회사는 회원의 서비스 이용 신청을 승낙한 때부터 서비스를 개시합니다. 다만, 일부 서비스의 경우 회사의 필요에 따라 지정된 일자부터 서비스를 개시할 수 있습니다.
            </p>
            <p>
                2. 서비스의 이용은 연중무휴 1일 24시간을 원칙으로 합니다. 다만, 회사의 업무상 또는 기술상의 이유로 서비스가 일시 중지되거나 운영상의 목적으로 회사가 정한 기간 동안 서비스가 일시 중지될 수 있습니다. 이러한 경우 회사는 사전 또는 사후에 이를 공지합니다.
            </p>
            <p>
                3. 회원은 서비스 이용 시 다음 각 호의 행위를 하여서는 안 됩니다.
            </p>
            <ul class="subList">
                <li>가. 타인의 정보 도용 및 허위 정보 등록 행위.</li>
                <li>나. 회사가 게시한 정보의 변경 또는 서비스의 정상적인 운영을 방해하는 행위.</li>
                <li>다. 회사 및 기타 제3자의 저작권 등 지적재산권에 대한 침해 행위.</li>
                <li>라. 회사 및 기타 제3자의 명예를 손상시키거나 업무를 방해하는 행위.</li>
                <li>마. 외설 또는 폭력적인 메시지, 화상, 음성, 기타 공서양속에 반하는 정보를 서비스에 공개 또는 게시하는 행위.</li>
                <li>바. 컴퓨터 소프트웨어, 하드웨어 또는 전기통신 장비의 정상적인 작동을 방해, 파괴할 목적으로 고안된 소프트웨어 바이러스, 기타 다른 컴퓨터 코드, 파일, 프로그램을 포함하고 있는 자료를 게시하는 행위.</li>
                <li>사. 회사의 동의 없이 영리를 목적으로 서비스를 이용하는 행위.</li>
                <li>아. 기타 불법적이거나 부당한 행위.</li>
            </ul>
            <p>
                4. 회사는 회원이 제3항의 행위를 하는 경우, 사전 통보 없이 서비스 이용을 제한하거나 회원 자격을 정지 또는 상실시킬 수 있습니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="privacySection">
        <h2 class="blockTitle">제5조 (개인정보 보호)</h2>
        <div class="contentParagraph">
            <p>
                1. 회사는 이용자의 개인정보를 보호하기 위해 「정보통신망 이용촉진 및 정보보호 등에 관한 법률」 및 「개인정보 보호법」 등 관련 법령에서 정하는 바를 준수합니다. 개인정보의 보호 및 사용에 대해서는 관련 법령 및 회사의 개인정보처리방침이 적용됩니다.
            </p>
            <p>
                2. 회사는 이용자의 개인정보를 수집할 때 서비스 제공을 위하여 필요한 최소한의 정보를 수집하며, 이용자의 동의를 받습니다. 수집된 개인정보는 동의 받은 목적 외의 용도로 이용되지 않으며, 새로운 이용 목적이 발생하거나 제3자에게 제공하는 경우에는 이용 목적 및 제공받는 자, 제공하는 개인정보 항목, 제공받는 자의 개인정보 이용 목적 및 보유·이용 기간 등을 이용자에게 알리고 동의를 받습니다.
            </p>
            <p>
                3. 이용자는 언제든지 자신의 개인정보를 열람하고 오류를 정정할 수 있으며, 개인정보 수집 및 이용에 대한 동의를 철회할 수 있습니다. 회사는 이용자의 요청이 있는 경우 지체 없이 필요한 조치를 취합니다.
            </p>
            <p>
                4. 회사는 수집된 개인정보의 안전성 확보를 위하여 기술적, 관리적 보호조치를 강구합니다. 여기에는 개인정보에 대한 접근 통제, 암호화, 보안 프로그램 설치 및 주기적인 점검 등이 포함됩니다.
            </p>
            <p>
                5. 회사는 개인정보처리방침을 수립하고 웹사이트에 공개하여 이용자가 언제든지 쉽게 확인할 수 있도록 합니다. 개인정보처리방침에는 개인정보의 수집 항목, 수집 및 이용 목적, 보유 및 이용 기간, 파기 절차 및 방법, 이용자 및 법정대리인의 권리 및 행사 방법, 개인정보 보호책임자의 연락처 등이 상세히 명시되어 있습니다.
            </p>
            <p>
                6. 회사는 이용자의 개인정보를 본인의 동의 없이 제3자에게 제공하지 않습니다. 다만, 법률에 특별한 규정이 있는 경우, 범죄 수사에 대한 협조 요청이 있는 경우, 통계 작성, 학술 연구 또는 시장 조사를 위하여 필요한 경우로서 특정 개인을 식별할 수 없는 형태로 제공하는 경우는 예외로 합니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="intellectualPropertySection">
        <h2 class="blockTitle">제6조 (지적 재산권)</h2>
        <div class="contentParagraph">
            <p>
                1. 회사가 제공하는 서비스 및 그 안에 포함된 모든 콘텐츠(텍스트, 이미지, 로고, 디자인, 소프트웨어 등)에 대한 저작권 및 기타 지적재산권은 회사에 귀속됩니다.
            </p>
            <p>
                2. 이용자는 회사가 제공하는 서비스를 이용함으로써 얻은 정보 중 회사 또는 제공업체에 지적재산권이 귀속된 정보를 회사의 사전 승낙 없이 복제, 송신, 출판, 배포, 방송 기타 방법에 의하여 영리 목적으로 이용하거나 제3자에게 이용하게 하여서는 안 됩니다.
            </p>
            <p>
                3. 회원이 서비스 내에 게시한 게시물에 대한 저작권은 해당 게시물의 저작자에게 귀속됩니다.
            </p>
            <p>
                4. 회원은 자신이 게시한 게시물이 타인의 저작권 등 지적재산권을 침해하지 않음을 보증하며, 이러한 침해로 인해 발생하는 모든 책임은 게시물을 게시한 회원에게 있습니다.
            </p>
            <p>
                5. 회원은 서비스 내에 게시물을 등록함으로써 회사에게 다음 각 호의 이용 권한을 부여합니다.
            </p>
            <ul class="subList">
                <li>가. 서비스 내에서 게시물을 복제, 전시, 전송, 배포할 수 있는 권리.</li>
                <li>나. 서비스의 홍보를 위한 목적으로 게시물을 복제, 수정, 전시, 전송, 배포할 수 있는 권리.</li>
                <li>다. 회사가 운영하는 다른 서비스에서도 게시물을 복제, 전시, 전송, 배포할 수 있는 권리.</li>
            </ul>
            <p>
                6. 회사는 회원의 게시물이 관련 법령 및 본 약관에 위배되거나 타인의 권리를 침해한다고 판단되는 경우, 사전 통보 없이 해당 게시물을 삭제하거나 접근을 차단할 수 있습니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="liabilitySection">
        <h2 class="blockTitle">제7조 (책임의 제한)</h2>
        <div class="contentParagraph">
            <p>
                1. 회사는 천재지변 또는 이에 준하는 불가항력으로 인하여 서비스를 제공할 수 없는 경우에는 서비스 제공에 관한 책임이 면제됩니다.
            </p>
            <p>
                2. 회사는 회원의 귀책사유로 인한 서비스 이용의 장애에 대하여는 책임을 지지 않습니다.
            </p>
            <p>
                3. 회사는 회원이 서비스를 이용하여 기대하는 손익이나 서비스를 통하여 얻은 자료로 인한 손해에 관하여 책임을 지지 않습니다.
            </p>
            <p>
                4. 회사는 회원이 서비스에 게재한 정보, 자료, 사실의 신뢰도 및 정확성 등 내용에 관하여는 책임을 지지 않습니다.
            </p>
            <p>
                5. 회사는 회원 상호간 또는 회원과 제3자 상호간에 서비스를 매개로 발생한 분쟁에 대하여 개입할 의무가 없으며, 이로 인한 손해를 배상할 책임도 없습니다.
            </p>
            <p>
                6. 회사는 무료로 제공되는 서비스 이용과 관련하여 관련 법령에 특별한 규정이 없는 한 어떠한 손해에 대해서도 책임을 지지 않습니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="indemnificationSection">
        <h2 class="blockTitle">제8조 (손해 배상)</h2>
        <div class="contentParagraph">
            <p>
                1. 회원이 이 약관의 규정을 위반하여 회사에 손해를 입힌 경우, 회원은 회사에 발생하는 모든 손해를 배상하여야 합니다.
            </p>
            <p>
                2. 회원이 서비스를 이용함에 있어 불법적인 행위나 이 약관을 위반하는 행위로 인하여 회사가 제3자로부터 손해배상 청구 또는 소송 등 각종 이의 제기를 받는 경우, 해당 회원은 자신의 책임과 비용으로 회사를 면책시켜야 하며, 회사가 면책되지 못한 경우 그로 인해 발생한 모든 손해를 배상하여야 합니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="noticesSection">
        <h2 class="blockTitle">제9조 (통지 및 연락)</h2>
        <div class="contentParagraph">
            <p>
                1. 회사가 회원에 대한 통지를 하는 경우, 회원이 회사에 미리 지정한 전자우편 주소, 문자메시지, 기타 연락처를 통하여 할 수 있습니다.
            </p>
            <p>
                2. 회사는 불특정다수 회원에 대한 통지의 경우 7일 이상 웹사이트 게시판에 게시함으로써 개별 통지에 갈음할 수 있습니다. 다만, 회원 본인의 거래와 관련하여 중대한 영향을 미치는 사항에 대하여는 개별 통지를 합니다.
            </p>
            <p>
                3. 회원은 회사에 대한 문의, 건의사항, 불편사항 등을 회사 웹사이트 내의 고객센터 또는 다음 연락처를 통해 전달할 수 있습니다.
            </p>
            <ul class="contactInfoList">
                <li class="contactDetail">이메일: <span class="contactValue">admin-주식회사-하림@mail.kr</span></li>
                <li class="contactDetail">전화: <span class="contactValue">82317721866</span></li>
                <li class="contactDetail">주소: <span class="contactValue">전라북도 익산시 망성면 황등남로 496</span></li>
            </ul>
        </div>
    </div>

    <div class="termsBlock" id="governingLawSection">
        <h2 class="blockTitle">제10조 (준거법 및 재판관할)</h2>
        <div class="contentParagraph">
            <p>
                1. 이 약관의 해석 및 회사와 회원 간의 분쟁에 대해서는 대한민국 법률이 적용됩니다.
            </p>
            <p>
                2. 서비스 이용과 관련하여 회사와 회원 간에 발생한 분쟁에 관한 소송은 민사소송법상의 관할법원에 제기합니다.
            </p>
        </div>
    </div>

    <div class="termsBlock" id="miscellaneousSection">
        <h2 class="blockTitle">제11조 (기타)</h2>
        <div class="contentParagraph">
            <p>
                1. 이 약관에서 정하지 아니한 사항과 이 약관의 해석에 관하여는 「전자상거래 등에서의 소비자보호에 관한 법률」, 「약관의 규제에 관한 법률」, 「정보통신망 이용촉진 및 정보보호 등에 관한 법률」 등 관련 법령 또는 상관례에 따릅니다.
            </p>
            <p>
                2. 이 약관의 일부 조항이 관련 법령에 위반되거나 무효로 되는 경우에도, 해당 조항의 무효는 약관의 나머지 조항의 유효성에 영향을 미치지 않습니다.
            </p>
            <p>
                3. 회사는 이 약관에 명시되지 않은 사항에 대해 별도의 정책을 수립하여 운영할 수 있습니다.
            </p>
        </div>
    </div>

    <div class="footerInfo" id="agreementDate">
        <p class="dateText">
            본 약관은 2025년 06월 28일부터 적용됩니다.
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