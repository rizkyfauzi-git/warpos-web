<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warteg POS Pro</title>
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="overflow-hidden h-screen">
    <div id="view-pos" class="view active">
        <main class="flex-1 p-6 flex flex-col h-screen overflow-hidden relative z-10 min-w-0">
            <!-- Header Section -->
            <header class="flex justify-between items-center mb-5 shrink-0">
                <h1 class="text-2xl font-extrabold tracking-tight text-(--text-main)">Warteg Cahaya Bahari</h1>
                <div class="flex gap-0.5 items-center">
                    <div class="user-profile">
                        <span>Kasir : <strong>Admin</strong></span>
                    </div>
                    <button class="btn-icon text-red-500">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                    </button>
                    <button class="btn-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                        </svg>
                    </button>
                </div>
            </header>
            <!-- Product Section -->
            <div id="product-grid"
                class="product-grid grid grid-cols-4 gap-4 overflow-y-auto overflow-x-hidden flex-1 min-h-0 w-full p-2 pb-12">
            </div>
        </main>
        <!-- Sidebar Cart -->
        <aside
            class="w-sm bg-white border-l border-gray-200 flex flex-col h-screen relative overflow-hidden shrink-0 z-10 shadow-lg">
            <!-- View 1 : Cart -->
            <div id="card-view" class="sidebar-view active absolute top-0 left-0 w-full h-full bg-white flex flex-col">
                <div class="p-1 border-b border-gray-200">
                    <h3 class="font-bold text-lg p-2 text-(--text-main)">Order Sekarang</h3>
                </div>
                <div id="card-items" class="card-items flex-1 overflow-y-auto p-1 flex flex-col gap-1"></div>
                <div class="p-6 border-t-gray-200 bg-gray-100">
                    <div
                        class="total flex justify-between mb-2 mt-4 pt-4 border-t border-gray-500 border-dashed font-bold text-lg">
                        <span>Total</span>
                        <span id="total-amount">Rp 0</span>
                    </div>
                    <button
                        class="w-full bg-(--primary) text-white border-0 p-4 rounded-(--radius) font-bold text-lg cursor-pointer mt-4 transition hover:bg-(--primary-dark)">PROSES
                        PEMBAYARAN</button>
                </div>

            </div>
        </aside>
    </div>

    <script src="assets/js/cart.js"></script>
</body>

</html>