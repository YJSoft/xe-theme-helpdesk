# Helpdesk

기술 지원 포럼에 어울리는 XE 반응형 테마입니다. Tailwind CSS 4 기반이며 XE 1.12.0-beta.1 이상과 PHP 5.3 이상에서 사용할 수 있습니다.

## 설치와 설정

쉬운설치에서 **Helpdesk 레이아웃**을 설치하면 게시판·회원·커뮤니케이션 스킨이 함께 설치됩니다. 직접 설치할 때는 아래 네 디렉터리를 XE 설치 폴더에 복사하세요.

- `layouts/helpdesk`
- `modules/board/skins/helpdesk`
- `modules/member/skins/helpdesk`
- `modules/communication/skins/helpdesk`

관리자 화면에서 레이아웃 인스턴스를 만들고 사이트 이름과 메뉴를 연결한 뒤 사이트 디자인에 적용하세요. 게시판 설정에서 게시판 스킨을, 회원·커뮤니케이션 모듈 설정에서 해당 스킨을 각각 선택하세요. 스킨은 다른 레이아웃에서도 사용할 수 있습니다. 별도의 모바일 뷰를 사용하는 XE 사이트는 모바일용 스킨 설정을 따르므로 이 반응형 화면을 사용하려면 모바일 뷰를 해제하세요.

PHP 5.3에서 추가 가입 항목을 사용하지 않는 사이트는 가입 화면을 열기 전에 빈 항목 처리를 고친 코어를 적용하세요. [XE 코어 수정 커밋](https://github.com/YJSoft/xe-core/commit/277863c02)

## 개발

레이아웃과 주요 화면은 XE Blade 템플릿입니다. 확장 가입 항목, 편집기, XML 필터와 연결되는 양식은 XE의 v1 폼 부분 템플릿을 함께 사용합니다. 디자인 원본은 `src/`에 있고 설치 파일에는 빌드된 CSS가 포함됩니다. 소스를 수정한 뒤 Node.js 20.19 이상에서 `npm ci`와 `npm run build`를 실행하세요.

## 라이선스

GPL-2.0-or-later. XE에서 가져온 양식과 프레임워크의 저작권 및 라이선스 표기는 [NOTICE](NOTICE)에 있습니다.

테스트용 XE에 설치한 후 `XE_ROOT=/path/to/xe php tests/templates.php`로 모든 템플릿을 컴파일하고 문법을 확인할 수 있습니다.

## 게시판 미리보기

![로컬 XE에서 촬영한 Helpdesk 게시판](preview.png)

검색과 분류는 글을 열었다가 목록으로 돌아와도 유지됩니다. 목록의 번호는 XE 문서 번호입니다.

게시판 스킨 1.0.1은 공지와 비밀글의 목록 표시를 바로잡았습니다.
