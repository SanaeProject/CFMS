<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="乙成隼士,松本浩成,永島愛貴,塩川海響,星川誠弥,中島悠翔">

    <link rel="icon" href="/images/CFMS.ico" sizes="any">
    <link rel="icon" href="/images/CFMS.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/images/CFMS.png">
    <meta name="keywords" content="nkc,名古屋工学院専門学校,文化祭">

    <!-- OGPタグ -->
    <meta property="og:title" content="ユーザーメインページ">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://nkc.sanae.dev">
    <meta property="og:image" content="/images/CFMS.png">
    <meta property="og:image:alt" content="CFMS">
    <meta property="og:description" content="ユーザー情報と獲得ポイントを確認するページ">

    <!-- タイトル・説明文 -->
    <title>ユーザーメインページ</title>
    <meta name="description" content="ユーザー情報、QRコード、獲得ポイント、アカウント状態を確認できます。">

    <!-- Bootstrap読み込み -->
    <link rel="stylesheet" href="/lib/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <script src="/lib/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

    <!-- QRコード生成ライブラリ -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <!-- csrf_token格納用 -->
    <input type="hidden" class="csrf_token" value="">
</head>

<body class="bg-light">

    <!-- ページ上部（ヘッダー下端）から下方向へドロップダウンする通知エリア -->
    <div id="statusNoticeArea" class="position-fixed top-0 start-50 translate-middle-x px-3 pt-2 text-center" style="z-index: 1080; max-width: 92vw;"></div>

    <!-- メインコンテンツ -->
    <main>
        <div class="container py-3" style="max-width: 900px;">

            <!-- アカウント状態 -->
            <section class="card shadow-sm mb-3">
                <div class="card-body p-3">
                    <h1 class="h5 fw-bold mb-3">アカウント状態</h1>

                    <span id="statusBadge" class="badge bg-secondary fs-6">
                        確認中
                    </span>

                    <p id="statusMessage" class="text-secondary small mt-2 mb-0">
                        アカウント情報を取得しています。
                    </p>
                </div>
            </section>

            <!-- ユーザー情報 -->
            <section class="card shadow-sm mb-3">
                <div class="card-body p-3">
                    <h2 class="h5 fw-bold mb-3">ユーザー情報</h2>

                    <label for="token" class="form-label fw-bold">
                        トークン
                    </label>

                    <div class="input-group mb-2">
                        <input type="text" id="token" class="form-control"
                            value="取得中..." readonly>

                        <button type="button" id="copyTokenButton"
                            class="btn btn-outline-secondary"
                            onclick="copyText('token')" disabled>
                            コピー
                        </button>
                    </div>

                    <p class="form-text mb-3">
                        QRコードには固定トークンを格納します。
                    </p>

                    <div id="pageMessage" role="status"></div>
                </div>
            </section>

            <!-- QRコード -->
            <section class="card shadow-sm mb-3">
                <div class="card-body p-3 text-center">
                    <h2 class="h5 fw-bold mb-3">ユーザーQRコード</h2>

                    <div class="d-flex justify-content-center">
                        <div id="qrcode" class="bg-white border rounded p-2">
                            <div class="text-secondary small p-4">
                                読み込み中...
                            </div>
                        </div>
                    </div>

                    <p id="qrDescription" class="text-secondary small mt-3 mb-1">
                        ユーザー情報を確認しています。
                    </p>

                    <div id="qrMessage" class="small" role="status"></div>
                </div>
            </section>

            <!-- ポイント合計 -->
            <section class="card border-primary shadow-sm mb-3">
                <div class="card-body p-3 text-center">
                    <h2 class="h5 fw-bold mb-2">獲得ポイント合計</h2>

                    <div class="display-4 fw-bold text-primary">
                        <span id="totalScore">0</span>
                        <span class="fs-5">pt</span>
                    </div>

                    <p class="text-secondary small mb-0">
                        これまでに獲得したポイント
                    </p>
                </div>
            </section>

            <!-- ポイント履歴 -->
            <section class="card shadow-sm mb-3">
                <div class="card-body p-3">
                    <h2 class="h5 fw-bold mb-3">ポイント獲得履歴</h2>

                    <div class="table-responsive">
                        <table class="table table-striped table-sm align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th scope="col">日時</th>
                                    <th scope="col">ブース</th>
                                    <th scope="col" class="text-end">ポイント</th>
                                </tr>
                            </thead>

                            <tbody id="scoreHistory">
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-3">
                                        読み込み中...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- 再ログイン -->
            <section class="card shadow-sm mb-3">
                <div class="card-body p-3">
                    <h2 class="h5 fw-bold mb-2">ログイン関係操作</h2>

                    <p class="text-secondary small">
                        セッション切れや端末変更時はこちら。
                    </p>

                    <div class="d-grid">
                        <button type="button" class="btn btn-outline-primary"
                            onclick="location.href='/user/user_login.php'">
                            再ログイン画面へ
                        </button>
                    </div>
                    <div class="text-secondary small mt-2">
                        <button type="button" class="btn btn-outline-danger btn-sm"
                            onclick="logout()">
                            ログアウト
                        </button>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- フッター読み込み -->
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/components/footer.php'; ?>

    <!-- CSRFトークンの自動埋め込み -->
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/components/fetch_csrf_token.php'; ?>

    <script>
        'use strict';

        /**
         * APIのベースURL
         */
        const API_BASE_URL = <?= json_encode(
                                    rtrim((string) (getenv('API_URL') ?: ''), '/'),
                                    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
                                ) ?>;

        /**
         * APIエンドポイント
         */
        const API_ENDPOINTS = {
            info: '/user/user_info.php',
            generate: '/user/user_generate.php',
            heartbeat: '/user/user_heartbeat.php'
        };

        // ハートビートの送信間隔：1分
        const HEARTBEAT_INTERVAL = 60 * 1000;

        // リアルタイム更新のポーリング間隔：5秒
        const REFRESH_INTERVAL = 5 * 1000;

        // ユーザー情報
        let user = null;

        // 現在描画済みのQRコード用トークン
        let renderedQrToken = null;

        // 直前のアカウント状態（'finished' | 'active' | 'inactive' | null）
        let prevStatusState = null;

        // 通知タイマー
        let statusNoticeTimer = null;

        // アカウント終了状態
        let isFinished = false;

        // 初期化の重複実行防止
        let isInitializing = false;

        // リアルタイム更新の重複実行防止
        let isRefreshing = false;

        // ハートビートのタイマー
        let heartbeatTimer = null;

        // リアルタイム更新のタイマー
        let refreshTimer = null;

        /**
         * ページ上部（ヘッダー下端）から下方向へドロップダウンで状態変化メッセージを表示する
         * @param {string} text
         * @param {string} variant
         */
        function showStatusNotice(text, variant = 'success') {
            const area = document.getElementById('statusNoticeArea');
            if (!area) return;

            if (statusNoticeTimer !== null) {
                clearTimeout(statusNoticeTimer);
                statusNoticeTimer = null;
            }

            area.replaceChildren();
            area.className = '';

            const isSuccess = variant === 'success';
            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            // フルスクリーン背景
            Object.assign(area.style, {
                position: 'fixed',
                inset: '0',
                width: '100%',
                height: '100%',
                maxWidth: 'none',
                padding: '0',
                zIndex: '2000',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                overflow: 'hidden',
                background: isSuccess ?
                    'radial-gradient(circle at center, rgba(25,180,120,0.92), rgba(5,65,65,0.97))' : 'radial-gradient(circle at center, rgba(70,80,95,0.94), rgba(15,20,30,0.98))',
                backdropFilter: 'blur(12px)',
                opacity: '0'
            });

            // 中央コンテンツ
            const content = document.createElement('div');

            Object.assign(content.style, {
                position: 'relative',
                zIndex: '2',
                display: 'flex',
                flexDirection: 'column',
                alignItems: 'center',
                justifyContent: 'center',
                textAlign: 'center',
                padding: '30px',
                color: '#fff',
                opacity: '0',
                transform: 'scale(0.7)'
            });

            // 大きなアイコン
            const icon = document.createElement('div');

            icon.textContent = isSuccess ? '✓' : '✦';

            Object.assign(icon.style, {
                width: '110px',
                height: '110px',
                borderRadius: '50%',
                border: '3px solid rgba(255,255,255,0.8)',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                fontSize: '65px',
                fontWeight: 'bold',
                background: 'rgba(255,255,255,0.12)',
                boxShadow: '0 0 50px rgba(255,255,255,0.25)',
                marginBottom: '30px'
            });

            // タイトル
            const title = document.createElement('h1');

            title.textContent = isSuccess ?
                'WELCOME!' :
                'THANKS FOR PLAYING!';

            Object.assign(title.style, {
                fontSize: 'clamp(2rem, 7vw, 4.5rem)',
                fontWeight: '900',
                letterSpacing: '0.08em',
                margin: '0 0 15px',
                textShadow: '0 0 25px rgba(255,255,255,0.4)'
            });

            // サブメッセージ
            const subtitle = document.createElement('p');

            subtitle.textContent = text;

            Object.assign(subtitle.style, {
                fontSize: 'clamp(1rem, 3vw, 1.5rem)',
                letterSpacing: '0.12em',
                opacity: '0.85',
                margin: '0'
            });

            content.append(icon, title, subtitle);
            area.appendChild(content);

            // 背景のアニメーション
            if (!reducedMotion && typeof area.animate === 'function') {
                area.animate(
                    [{
                            opacity: 0
                        },
                        {
                            opacity: 1
                        }
                    ], {
                        duration: 700,
                        easing: 'ease-out',
                        fill: 'forwards'
                    }
                );

                // 中央コンテンツの登場
                content.animate(
                    [{
                            opacity: 0,
                            transform: 'scale(0.7) translateY(40px)',
                            filter: 'blur(15px)'
                        },
                        {
                            opacity: 1,
                            transform: 'scale(1.08) translateY(-5px)',
                            filter: 'blur(0)'
                        },
                        {
                            opacity: 1,
                            transform: 'scale(1) translateY(0)',
                            filter: 'blur(0)'
                        }
                    ], {
                        duration: 1000,
                        easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                        fill: 'forwards'
                    }
                );

                // アイコンの登場
                icon.animate(
                    [{
                            opacity: 0,
                            transform: 'scale(0) rotate(-90deg)'
                        },
                        {
                            opacity: 1,
                            transform: 'scale(1.2) rotate(10deg)'
                        },
                        {
                            opacity: 1,
                            transform: 'scale(1) rotate(0)'
                        }
                    ], {
                        duration: 900,
                        easing: 'cubic-bezier(0.34, 1.56, 0.64, 1)',
                        fill: 'forwards'
                    }
                );

                // 背景の光のリング
                const ring = document.createElement('div');

                Object.assign(ring.style, {
                    position: 'absolute',
                    width: 'min(70vw, 70vh)',
                    aspectRatio: '1',
                    border: '2px solid rgba(255,255,255,0.35)',
                    borderRadius: '50%',
                    pointerEvents: 'none',
                    zIndex: '1'
                });

                area.appendChild(ring);

                ring.animate(
                    [{
                            opacity: 0,
                            transform: 'scale(0.3)'
                        },
                        {
                            opacity: 0.8,
                            transform: 'scale(1)'
                        },
                        {
                            opacity: 0,
                            transform: 'scale(1.6)'
                        }
                    ], {
                        duration: 1600,
                        easing: 'ease-out',
                        fill: 'forwards'
                    }
                );

            } else {
                area.style.opacity = '1';
                content.style.opacity = '1';
                content.style.transform = 'none';
            }

            // 自動終了
            statusNoticeTimer = setTimeout(() => {
                if (!area.contains(content)) {
                    statusNoticeTimer = null;
                    return;
                }

                const close = () => {
                    area.replaceChildren();
                    area.className = '';
                    area.removeAttribute('style');
                    statusNoticeTimer = null;
                };

                if (!reducedMotion && typeof area.animate === 'function') {
                    const fadeOut = area.animate(
                        [{
                                opacity: 1,
                                transform: 'scale(1)'
                            },
                            {
                                opacity: 0,
                                transform: isSuccess ?
                                    'scale(1.08)' : 'scale(0.96)'
                            }
                        ], {
                            duration: 700,
                            easing: 'ease-in',
                            fill: 'forwards'
                        }
                    );

                    fadeOut.onfinish = close;
                } else {
                    close();
                }

            }, 3500);
        }

        /**
         * APIのURLを生成する
         * @param {string} endpoint
         * @returns {string}
         */
        function getApiUrl(endpoint) {
            return API_BASE_URL + endpoint;
        }

        /**
         * CSRFトークンを取得する
         * fetch_csrf_token.phpによる埋め込みを利用する
         * @returns {string}
         */
        function getCsrfToken() {
            const csrfInput =
                document.querySelector('input[name="csrf_token"]') ||
                document.querySelector('input.csrf_token');

            return csrfInput && typeof csrfInput.value === 'string' ?
                csrfInput.value.trim() :
                '';
        }

        /**
         * CSRFトークンがDOMに挿入され、値が設定されるまで待機する。
         * valueプロパティだけが更新される実装にも対応するため、定期確認します。
         * @param {number} timeoutMs
         * @returns {Promise<string>}
         */
        function waitForCsrfToken(timeoutMs = 15000) {
            return new Promise((resolve, reject) => {
                const startedAt = Date.now();
                const timer = setInterval(() => {
                    const csrfToken = getCsrfToken();

                    if (csrfToken !== '') {
                        clearInterval(timer);
                        resolve(csrfToken);
                        return;
                    }

                    if (Date.now() - startedAt >= timeoutMs) {
                        clearInterval(timer);
                        reject(new Error(
                            'CSRFトークンを取得できませんでした。ページを再読み込みしてください。'
                        ));
                    }
                }, 50);
            });
        }

        /**
         * APIリクエストを送信する。CSRFトークンが取得できるまで送信を開始しません。
         * @param {string} endpoint
         * @param {Object|null} body
         * @returns {Promise<{response: Response, data: Object}>}
         */
        async function requestApi(endpoint, body = {}) {
            const csrfToken = await waitForCsrfToken();
            const response = await fetch(getApiUrl(endpoint), {
                method: 'POST',
                credentials: 'include',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    ...(body || {}),
                    csrf_token: csrfToken
                })
            });

            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                const error = new Error(
                    'APIのレスポンスがJSONではありません。'
                );
                error.status = response.status;
                throw error;
            }

            const data = await response.json();
            if (!response.ok || data.success !== true) {
                const error = new Error(
                    data.message ||
                    'API通信に失敗しました。HTTP ' + response.status
                );
                error.status = response.status;
                error.data = data;
                throw error;
            }

            return {
                response,
                data
            };
        }

        /**
         * 最新のユーザー情報を取得する
         * @returns {Promise<Object>}
         */
        async function fetchUserInfo() {
            const infoResult = await requestApi(
                API_ENDPOINTS.info, {}
            );
            const info = infoResult.data.data;

            if (!info || typeof info.token !== 'string') {
                throw new Error('ユーザー情報APIのレスポンスが不正です。');
            }

            return info;
        }

        /**
         * ページを初期化する
         * 生成APIはセッション内の既存ユーザーを返すため、先に呼び出しても重複生成されません。
         */
        async function initializePage() {
            if (isInitializing) {
                return;
            }

            isInitializing = true;

            try {
                // 既存セッションなら既存ユーザーを返し、未生成の場合だけ新規作成します。
                const generateResult = await requestApi(
                    API_ENDPOINTS.generate, {}
                );
                const generatedUser = generateResult.data.data;

                if (
                    !generatedUser ||
                    typeof generatedUser.token !== 'string' ||
                    generatedUser.token.length !== 10
                ) {
                    throw new Error('ユーザー生成APIから有効な10文字のトークンを取得できませんでした。');
                }

                // ポイント履歴・合計・終了日時などを取得します。
                const info = await fetchUserInfo();

                // ユーザーの特定にはtokenを使用し、DB内部IDはフロントエンドに公開しません。
                user = {
                    ...generatedUser,
                    ...info
                };

                renderUserInfo();
                renderScores();
                renderStatus();
                startHeartbeat();
                startRealtimeRefresh();

            } catch (error) {
                console.error('初期化エラー:', error);

                showMessage(
                    'pageMessage',
                    error.message || 'ユーザー情報の取得に失敗しました。',
                    'danger'
                );
                renderHistoryError();

                document.getElementById('statusBadge').className =
                    'badge bg-danger fs-6';
                document.getElementById('statusBadge').textContent = '取得失敗';
                document.getElementById('statusMessage').textContent =
                    'ユーザー情報を取得できませんでした。時間をおいて再読み込みしてください。';

            } finally {
                isInitializing = false;
            }
        }

        /**
         * ユーザー情報をリアルタイム更新する
         */
        async function refreshUserInfo() {
            if (!user || isFinished || isRefreshing || isInitializing) {
                return;
            }

            if (document.visibilityState === 'hidden') {
                return;
            }

            isRefreshing = true;

            try {
                const info = await fetchUserInfo();

                user = {
                    ...user,
                    ...info
                };

                renderUserInfo();
                renderScores();
                renderStatus();

                if (isFinished) {
                    stopRealtimeRefresh();
                    stopHeartbeat();
                }
            } catch (error) {
                console.error('リアルタイム更新エラー:', error);
            } finally {
                isRefreshing = false;
            }
        }

        /**
         * リアルタイム更新のポーリングを開始する
         */
        function startRealtimeRefresh() {
            stopRealtimeRefresh();

            if (!user || isFinished) {
                return;
            }

            refreshTimer = setInterval(
                refreshUserInfo,
                REFRESH_INTERVAL
            );
        }

        /**
         * リアルタイム更新のポーリングを停止する
         */
        function stopRealtimeRefresh() {
            if (refreshTimer !== null) {
                clearInterval(refreshTimer);
                refreshTimer = null;
            }
        }

        /**
         * ユーザー情報を表示する
         */
        function renderUserInfo() {
            if (typeof user.token === 'string' && user.token.length > 0) {
                document.getElementById('token').value = user.token;
                document.getElementById('copyTokenButton').disabled = false;

                if (renderedQrToken !== user.token) {
                    renderQRCode();
                }
            } else {
                renderedQrToken = null;
                document.getElementById('token').value = '取得できません';
                document.getElementById('copyTokenButton').disabled = true;

                const qr = document.getElementById('qrcode');
                qr.replaceChildren();
                qr.textContent = 'QRコードを表示できません。';

                document.getElementById('qrDescription').textContent =
                    'APIからトークンを取得できませんでした。';

                document.getElementById('qrMessage').className =
                    'text-danger small';

                document.getElementById('qrMessage').textContent =
                    'ユーザー情報APIからトークンを取得できませんでした。';
            }
        }

        /**
         * トークンからQRコードを生成する
         */
        function renderQRCode() {
            const qr = document.getElementById('qrcode');
            const qrMessage = document.getElementById('qrMessage');

            qr.replaceChildren();
            qrMessage.textContent = '';

            if (!user || !user.token) {
                renderedQrToken = null;
                qr.textContent = 'トークンがありません。';
                return;
            }

            if (typeof QRCode === 'undefined') {
                renderedQrToken = null;
                qr.textContent = 'QRコードを生成できません。';
                qrMessage.textContent =
                    'QRコード生成ライブラリを確認してください。';
                return;
            }

            new QRCode(qr, {
                text: user.token,
                width: 200,
                height: 200,
                correctLevel: QRCode.CorrectLevel.M
            });

            renderedQrToken = user.token;

            document.getElementById('qrDescription').textContent =
                'スタッフにこのQRコードを提示してください。';

            qrMessage.className = 'text-success small';
            qrMessage.textContent = 'QRコード生成済み';
        }

        /**
         * アカウント状態を表示する
         */
        function renderStatus() {
            const badge = document.getElementById('statusBadge');
            const message = document.getElementById('statusMessage');

            const finishedAt = user ? user.finishedAt : null;
            const isActive = user ? user.isActive : false;

            isFinished = Boolean(finishedAt);

            const currentStatusState = isFinished ?
                'finished' :
                (isActive ? 'active' : 'inactive');

            if (prevStatusState !== null && prevStatusState !== currentStatusState) {
                if (currentStatusState === 'active') {
                    showStatusNotice('Welcome!', 'success');
                } else if (prevStatusState === 'active' && currentStatusState !== 'active') {
                    showStatusNotice('Thanks for playing!', 'secondary');
                }
            }

            prevStatusState = currentStatusState;

            if (isFinished) {
                badge.className = 'badge bg-danger fs-6';
                badge.textContent = '終了';

                message.textContent =
                    'アカウントは終了しています。QRコードを利用した得点付与はできません。終了日時：' +
                    formatDate(finishedAt);

                document.getElementById('qrDescription').textContent =
                    '終了済みアカウントのため、QRコードを利用した得点付与はできません。';

                document.getElementById('qrMessage').className =
                    'text-danger small';

                document.getElementById('qrMessage').textContent =
                    'アカウント終了済み';

            } else if (isActive) {
                badge.className = 'badge bg-success fs-6';
                badge.textContent = '有効';

                message.textContent = 'アカウントは有効です。';

            } else {
                badge.className = 'badge bg-warning text-dark fs-6';
                badge.textContent = '未アクティベート';

                message.textContent =
                    'アカウントはまだ有効化されていません。';
            }
        }

        /**
         * ポイント履歴と合計を表示する
         *
         * scores:
         * [{scoreId, score, storeId, storeName, createdAt}]
         */
        function renderScores() {
            const tbody = document.getElementById('scoreHistory');

            const scores = user && Array.isArray(user.scores) ?
                user.scores : [];

            const totalScore =
                user && Number.isSafeInteger(user.totalScore) ?
                user.totalScore :
                scores.reduce(
                    (sum, item) => sum + (Number(item.score) || 0),
                    0
                );

            document.getElementById('totalScore').textContent =
                totalScore.toLocaleString('ja-JP');

            tbody.replaceChildren();

            if (scores.length === 0) {
                const tr = document.createElement('tr');
                const td = document.createElement('td');

                td.colSpan = 3;
                td.className = 'text-center text-secondary py-3';
                td.textContent = 'ポイント獲得履歴はありません。';

                tr.appendChild(td);
                tbody.appendChild(tr);
                return;
            }

            scores.forEach(item => {
                const tr = document.createElement('tr');

                const dateCell = document.createElement('td');
                dateCell.className = 'small text-nowrap';
                dateCell.textContent = formatDate(item.createdAt);

                const boothCell = document.createElement('td');
                boothCell.className = 'text-nowrap';
                boothCell.textContent =
                    item.storeName || ('ブース' + item.storeId);

                const pointsCell = document.createElement('td');
                pointsCell.className =
                    'text-end fw-bold text-primary text-nowrap';

                const score = Number(item.score) || 0;

                pointsCell.textContent =
                    score.toLocaleString('ja-JP') + ' pt';

                tr.append(dateCell, boothCell, pointsCell);
                tbody.appendChild(tr);
            });
        }

        /**
         * 履歴取得に失敗した場合の表示
         */
        function renderHistoryError() {
            const tbody = document.getElementById('scoreHistory');
            tbody.replaceChildren();

            const tr = document.createElement('tr');
            const td = document.createElement('td');

            td.colSpan = 3;
            td.className = 'text-center text-danger py-3';
            td.textContent = 'ポイント履歴を取得できませんでした。';

            tr.appendChild(td);
            tbody.appendChild(tr);
        }

        /**
         * ハートビートを送信する
         * 1分に1回、セッションの生存を報告する
         */
        async function sendHeartbeat() {
            if (!user || isFinished) {
                return;
            }

            try {
                const result = await requestApi(
                    API_ENDPOINTS.heartbeat, {}
                );

                if (!result.data.success) {
                    console.warn(
                        'ハートビートに失敗しました。',
                        result.data.message || ''
                    );
                }

            } catch (error) {
                console.error('ハートビート送信エラー:', error);
            }
        }

        /**
         * ハートビートを開始する
         */
        function startHeartbeat() {
            stopHeartbeat();

            if (!user || isFinished) {
                return;
            }

            // ページ表示直後に送信
            sendHeartbeat();

            // 以降1分ごとに送信
            heartbeatTimer = setInterval(
                sendHeartbeat,
                HEARTBEAT_INTERVAL
            );
        }

        /**
         * ハートビートを停止する
         */
        function stopHeartbeat() {
            if (heartbeatTimer !== null) {
                clearInterval(heartbeatTimer);
                heartbeatTimer = null;
            }
        }

        /**
         * 日時を表示する
         * @param {string|Date|null} date
         * @returns {string}
         */
        function formatDate(date) {
            if (!date) {
                return '-';
            }

            const parsedDate = date instanceof Date ?
                date :
                new Date(date);

            if (Number.isNaN(parsedDate.getTime())) {
                return String(date);
            }

            return new Intl.DateTimeFormat('ja-JP', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            }).format(parsedDate);
        }

        /**
         * トークンをコピーする
         * @param {string} elementId
         */
        async function copyText(elementId) {
            const input = document.getElementById(elementId);

            if (
                !input.value ||
                input.value === '取得できません' ||
                input.value === '取得中...'
            ) {
                showMessage(
                    'pageMessage',
                    'コピーする情報がありません。',
                    'warning'
                );
                return;
            }

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(input.value);
                } else {
                    input.focus();
                    input.select();

                    if (!document.execCommand('copy')) {
                        throw new Error('コピーに失敗しました。');
                    }
                }

                showMessage(
                    'pageMessage',
                    'コピーしました。',
                    'success'
                );

            } catch (error) {
                showMessage(
                    'pageMessage',
                    'コピーできません。手動でコピーしてください。',
                    'warning'
                );
            }
        }

        /**
         * ログアウトする
         */
        function logout() {
            if (confirm('ログアウトしますか？')) {
                fetch(getApiUrl('/user/logout.php'), {
                    method: 'POST',
                    credentials: 'include',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        csrf_token: getCsrfToken()
                    })
                }).then(response => {
                    if (!response.ok) {
                        throw new Error('ログアウトに失敗しました。');
                    }
                    return response.json();
                }).then(data => {
                    if (data.success) {
                        alert('ログアウトしました。');
                        location.href = '/user/user_main.php';
                    } else {
                        throw new Error(data.message || 'ログアウトに失敗しました。');
                    }
                }).catch(error => {
                    console.error('ログアウトエラー:', error);
                    alert('ログアウトできませんでした。時間をおいて再度お試しください。');
                });
            }
        }

        /**
         * メッセージを表示する
         * @param {string} elementId
         * @param {string} message
         * @param {string} type
         */
        function showMessage(elementId, message, type) {
            const element = document.getElementById(elementId);
            element.replaceChildren();

            const alertElement = document.createElement('div');
            alertElement.className =
                'alert alert-' + type + ' py-2 mb-0';
            alertElement.setAttribute('role', 'alert');
            alertElement.textContent = message;

            element.appendChild(alertElement);
        }

        // ページ表示時に初期化する
        document.addEventListener('DOMContentLoaded', initializePage);

        // ブラウザの戻る／進むキャッシュ（bfcache）から復帰した際にタイマーと最新情報を再開する
        window.addEventListener('pageshow', function(event) {
            if (event.persisted && user && !isFinished) {
                startHeartbeat();
                startRealtimeRefresh();
                refreshUserInfo();
            }
        });

        // タブ再表示・画面復帰時に最新情報へ更新する
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                refreshUserInfo();
            }
        });

        window.addEventListener('focus', function() {
            refreshUserInfo();
        });

        // ページを離れるときにタイマーを停止する
        window.addEventListener('pagehide', function() {
            stopHeartbeat();
            stopRealtimeRefresh();
        });
    </script>

</body>

</html>