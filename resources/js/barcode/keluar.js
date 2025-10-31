import db from "../dexie";
import { ulid } from "ulid";

window.scannedProduct = [];
window.products = [];

function showBootstrapToast({
    title = "Bootstrap",
    message = "See? Just like this.",
    time = "just now",
    image = "",
}) {
    const toastContainer = document.getElementById("toastContainer");

    // Buat elemen toast
    const toastEl = document.createElement("div");
    toastEl.className = "toast";
    toastEl.setAttribute("role", "alert");
    toastEl.setAttribute("aria-live", "assertive");
    toastEl.setAttribute("aria-atomic", "true");

    toastEl.innerHTML = `
      <div class="toast-header">
        ${
            image
                ? `<img src="${image}" class="rounded me-2" alt="icon" width="20" height="20">`
                : ""
        }
        <strong class="me-auto">${title}</strong>
        <small class="text-muted">${time}</small>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body">
        ${message}
      </div>
    `;

    toastContainer.appendChild(toastEl);

    // Inisialisasi dan tampilkan toast
    const bsToast = new bootstrap.Toast(toastEl, { delay: 3000 });
    bsToast.show();

    // Hapus dari DOM setelah toast selesai
    toastEl.addEventListener("hidden.bs.toast", () => toastEl.remove());
}

function formatTanggalWIB(date = new Date()) {
    // Buat formatter untuk hari (Sunday), tanggal (4), bulan (May), tahun (2025)
    const hari = new Intl.DateTimeFormat("id-ID", { weekday: "long" }).format(
        date
    );
    const tanggal = date.getDate();
    const bulan = new Intl.DateTimeFormat("id-ID", { month: "long" }).format(
        date
    );
    const tahun = date.getFullYear();

    // Ambil waktu dalam WIB (UTC+7)
    const wibDate = new Date(
        date.toLocaleString("en-US", { timeZone: "Asia/Jakarta" })
    );
    const jam = wibDate.getHours().toString().padStart(2, "0");
    const menit = wibDate.getMinutes().toString().padStart(2, "0");

    return `${hari}, ${tanggal} ${bulan} ${tahun} - ${jam}.${menit} WIB`;
}

window.addEventListener("DOMContentLoaded", () => {
    const notFocusModal = new bootstrap.Modal(
        document.getElementById("lostFocusModal"),
        { backdrop: "static", keyboard: false }
    );
    const notificationNotFocus = document.getElementById(
        "notificationNotFocus"
    );
    window.addEventListener("visibilitychange", () => {
        if (document.hidden) {
            notificationNotFocus?.classList?.remove("d-none");
            notFocusModal.show();
        } else {
            notificationNotFocus?.classList?.add("d-none");
            notFocusModal.hide();
        }
    });

    window.addEventListener("blur", () => {
        notificationNotFocus?.classList?.remove("d-none");
        notFocusModal.show();
    });

    window.addEventListener("focus", () => {
        notificationNotFocus?.classList?.add("d-none");
        notFocusModal.hide();
    });
});

async function getProducts() {
    const response = await fetch("/api/products", {
        method: "POST",
        credentials: "include",
    });
    const data = await response.json();
    return data;
}

window.addEventListener("DOMContentLoaded", async () => {
    const products = await db.keluar.toArray();

    renderProducts(products);
    refreshStats(products);
});

window.addEventListener("DOMContentLoaded", async () => {
    const products = await getProducts().catch(() => {
        showBootstrapToast({
            title: "Sistem",
            message: "Gagal memuat produk",
            time: "baru saja",
        });
    });

    if (!products) {
        showBootstrapToast({
            title: "Sistem",
            message: "Gagal memuat produk",
            time: "baru saja",
        });
        return;
    }

    window.products = products;

    const readyModalEl = document.getElementById("readyModal");
    const readyModal = new bootstrap.Modal(readyModalEl, {
        backdrop: "static",
        keyboard: false,
    });

    readyModalEl.addEventListener("shown.bs.modal", () => {
        // Saat modal muncul, pasang event listener keyboard
        const handleKeyDown = (e) => {
            if (e.key === "Enter" || e.key === " ") {
                readyModal.hide();
                startScanning();
                document.removeEventListener("keydown", handleKeyDown);
            }
        };

        document.addEventListener("keydown", handleKeyDown);

        // Hapus listener saat modal ditutup
        readyModalEl.addEventListener(
            "hidden.bs.modal",
            () => {
                document.removeEventListener("keydown", handleKeyDown);
            },
            { once: true }
        );
    });

    readyModal.show();
});

async function startScanning() {
    if (Notification.permission !== "granted") {
        showBootstrapToast({
            title: "Sistem",
            message:
                "Notifikasi tidak diberikan, silahkan berikan akses secara manual",
            time: "baru saja",
        });

        document
            .querySelector("#notificationDenied")
            .classList.remove("d-none");

        Notification.requestPermission();
    } else {
        new Notification("Aplikasi Siap Digunakan", {
            body: "Silahkan mulai scan stok keluar",
        });
        showBootstrapToast({
            title: "Sistem",
            message: "Sistem siap digunakan",
            time: "baru saja",
        });
        document.getElementById("readyToScan").play();
    }

    let buffer = "";
    let timeout = null;
    let scannerActive = true;
    let lastKeyTime = null;
    const END_DELAY = 200; // delay untuk tunggu semua data
    const SCANNER_SPEED_THRESHOLD = 20; // kecepatan input scanner
    const keyTimestamps = [];

    let wasPasteEvent = false;

    document.addEventListener("paste", () => {
        wasPasteEvent = true;
        // Optional: log/debug
        console.warn("Paste detected");
    });

    const loadingModal = new bootstrap.Modal(
        document.getElementById("scannerLoadingModal"),
        {
            backdrop: "static",
            keyboard: false,
        }
    );

    window.addEventListener("focus", () => {
        scannerActive = true;
        console.log("✅ Fokus kembali, scanner aktif");
    });

    window.addEventListener("blur", () => {
        scannerActive = false;
        clearScannerData();
        loadingModal.hide(); // pastikan modal disembunyikan
        console.warn("🚫 Fokus hilang, data scanner dihapus");
    });

    window.addEventListener("keydown", (e) => {
        if (!scannerActive) return; // Abaikan jika tidak aktif

        if (wasPasteEvent) {
            wasPasteEvent = false; // reset untuk event berikutnya
            return; // abaikan, ini bukan dari scanner
        }

        // Abaikan jika fokus sedang di input, textarea, atau konten yang bisa diketik
        const target = e.target;
        const isEditable =
            target instanceof HTMLInputElement ||
            target instanceof HTMLTextAreaElement ||
            target.isContentEditable;

        if (isEditable) return;

        const now = Date.now();
        let interval = 0;

        if (lastKeyTime !== null) {
            interval = now - lastKeyTime;
            keyTimestamps.push(interval);
        }

        lastKeyTime = now;

        // Masukkan karakter ke buffer
        if (e.key.length === 1 || e.key === "Enter") {
            buffer += e.key === "Enter" ? "\n" : e.key;
            keyTimestamps.push(interval);
        }

        const averageInterval =
            keyTimestamps.reduce((a, b) => a + b, 0) / keyTimestamps.length;
        const isLikelyScanner =
            keyTimestamps.length >= 5 &&
            averageInterval < SCANNER_SPEED_THRESHOLD;

        if (isLikelyScanner) {
            if (!loadingModal._isShown) {
                loadingModal.show();
                console.log("🚀 Tampilkan modal loading karena input scanner");
            }
        }

        clearTimeout(timeout);
        timeout = setTimeout(async () => {
            if (buffer.trim()) {
                const averageInterval =
                    keyTimestamps.reduce((a, b) => a + b, 0) /
                    keyTimestamps.length;
                const isLikelyScanner =
                    keyTimestamps.length >= 5 &&
                    averageInterval < SCANNER_SPEED_THRESHOLD;

                if (isLikelyScanner) {
                    await handleScan(buffer.trim());
                } else {
                    showBootstrapToast({
                        title: "Sistem",
                        message: "Input tidak valid",
                        time: "baru saja",
                    });
                }

                loadingModal.hide(); // sembunyikan modal setelah selesai
            }

            clearScannerData();
        }, END_DELAY);
    });

    function clearScannerData() {
        buffer = "";
        keyTimestamps.length = 0;
        lastKeyTime = null;
        clearTimeout(timeout);
    }

    async function handleScan(value) {
        const barcodes = value
            ?.split("\n")
            ?.filter((val) => !val.includes("%%"));

        const availableProducts = [];

        for (const barcode of barcodes) {
            const product = window.products.find(
                (product) => product.barcode === barcode
            );

            if (!product) {
                showBootstrapToast({
                    title: "Sistem",
                    message: "Barang tidak ditemukan",
                    time: "baru saja",
                });
            } else {
                availableProducts.push({
                    id: ulid(),
                    barcode: product.barcode,
                    name: product.name,
                    original_price: product.price,
                    price: product.price,
                    timestamp: Math.floor(Date.now() / 1000),
                });
            }
        }

        try {
            await db.keluar.bulkAdd(availableProducts);
            console.log("Sudah masuk db");
            await renderProducts(availableProducts);
            console.log("Sudah render");
            await refreshStats();
            console.log("Sudah refresh");
        } catch (err) {
            console.error(err);
            showBootstrapToast({
                title: "Sistem",
                message: "Gagal menyimpan produk",
                time: "baru saja",
            });
        }
    }

    document.querySelector("#scanningContainer").classList.remove("d-none");
}

async function renderProducts(products = [], clearExisting = false) {
    const tblBodyEl = document.querySelector("#stokKeluarTable tbody");
    const fragment = document.createDocumentFragment();

    if (clearExisting) {
        tblBodyEl.innerHTML = "";
    }

    // Hapus row kosong jika ada
    tblBodyEl.querySelector("#emptyRow")?.remove();

    const soldToOptions =
        typeof window.soldToOptions === "object" ? window.soldToOptions : {};
    const defaultSoldTo = window.defaultSoldTo ?? "";

    for (const product of products) {
        const soldtoOptionsEl = [];
        const currentSoldTo = product?.sold_to ?? defaultSoldTo;
        for (const [key, val] of Object.entries(soldToOptions)) {
            soldtoOptionsEl.push(
                `<option value="${key}" ${
                    key === currentSoldTo ? "selected" : ""
                }>${val}</option>">`
            );
        }

        const trEl = document.createElement("tr");
        trEl.setAttribute("id", product.id);
        trEl.innerHTML = `
            <td>${product.name}</td>
            <td class="text-center"><span style="padding: 2px 6px; border-radius:3px; background: #d63939;color: #fff">
                Barang Keluar
            </span></td>
            <td class="text-center">1</td>
            <td class="text-end">${String(product.original_price).replace(
                /\B(?=(\d{3})+(?!\d))/g,
                "."
            )}</td>
            <td class="text-center">
                <input type="text" class="form-control form-control-sm" value="${String(
                    product.price
                ).replace(
                    /\B(?=(\d{3})+(?!\d))/g,
                    "."
                )}" oninput="debounceInput(this, formatRibuan, 300)" data-product-id="${
            product.id
        }">
            </td>
            <td>${formatTanggalWIB(new Date(product.timestamp * 1000))} </td>
            <td>
            <select class="form-control form-control-sm soldOptions" data-product-id="${
                product.id
            }" onchange="updateSoldTo(this)">${soldtoOptionsEl.join(
            ""
        )}</select>
            </td>
            <td class="text-center">
                <button class="btn btn-danger btn-sm" type="button" onclick="removeProduct('${
                    product.id
                }')">
                    <svg class="icon icon-2 m-0" xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-x"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                </button>
            </td>
        `;
        fragment.appendChild(trEl);
    }

    tblBodyEl.appendChild(fragment); // Append semua sekaligus
}

async function refreshStats(products = [], sendNotification = true) {
    if (products?.length < 1) {
        products = await db.keluar.toArray();
    }
    products.sort((a, b) => a.name.localeCompare(b.name));

    document.querySelectorAll(".totalQuantity").forEach((el) => {
        el.textContent = products.length ?? 0;
    });
    const uniqueProducts = Object.values(
        products.reduce((acc, item) => {
            acc[item.barcode] = item; // Unik berdasarkan `name`
            return acc;
        }, {})
    );
    const countUnique = products.reduce((acc, item) => {
        acc[item.barcode] = (acc[item.barcode] || 0) + 1;
        return acc;
    }, {});

    const overviewContainerEl = document.querySelector("#perProductsOverview");
    const fragment = document.createDocumentFragment();

    const mainDivEl = document.createElement("div");
    mainDivEl.className = "datagrid-row";
    mainDivEl.innerHTML = `
            <div class="datagrid-title">Total Barang Keluar</div>
            <div class="datagrid-content totalQuantity">${
                products.length ?? 0
            }</div>
        `;
    fragment.appendChild(mainDivEl);

    for (const product of uniqueProducts) {
        const divEl = document.createElement("div");
        divEl.className = "datagrid-row";
        divEl.innerHTML = `
            <div class="datagrid-title fw-bold">${product.name}</div>
            <div class="datagrid-content fw-bold">${
                countUnique[product.barcode] ?? 0
            } pcs</div>
        `;
        fragment.appendChild(divEl);
    }

    if (sendNotification) {
        showBootstrapToast({
            title: "Sistem",
            message: `Berhasil memuat ${products.length} stok keluar`,
            time: "baru saja",
        });
    }

    overviewContainerEl.innerHTML = "";
    overviewContainerEl.appendChild(fragment);
}

async function removeProduct(id) {
    await db.keluar.delete(id);
    const products = await db.keluar.toArray();

    await renderProducts(products, true);
    await refreshStats(products, false);

    // showBootstrapToast({
    //     title: "Sistem",
    //     message: "Berhasil menghapus stok keluar",
    //     time: "baru saja",
    // })

    // await refreshStats();
    // document.getElementById(id)?.remove();
}

async function clearAll() {
    await db.keluar.clear();
    await renderProducts([], true);
    await refreshStats([], false);

    showBootstrapToast({
        title: "Sistem",
        message: "Berhasil menghapus semua stok keluar",
        time: "baru saja",
    });
}

// Terjual Harga Normal/Diskon
async function send() {
    const products = await db.keluar.toArray();

    const data = products.map((product) => {
        return {
            barcode: product.barcode,
            price: product.price,
            sold_to: product?.sold_to ?? window.defaultSoldTo,
            timestamp: product.timestamp,
        };
    });

    const processUrl = new URL(
        "/barcode/keluar-process",
        window.location.origin
    );

    const res = await fetch(processUrl, {
        method: "POST",
        body: JSON.stringify({
            products: data,
        }),
        headers: {
            "Content-Type": "application/json",
        },
        credentials: "include",
    });

    if (res.ok) {
        await clearAll();
        showBootstrapToast({
            title: "Sistem",
            message:
                (await res.json())?.message ?? "Berhasil mengirim stok keluar",
            time: "baru saja",
        });
    }
}

// Terjual Harga Paket Hemat
async function sendPackageDeal() {
    const products = await db.keluar.toArray();

    const data = products.map((product) => {
        return {
            barcode: product.barcode,
            price: product.price,
            sold_to: product?.sold_to ?? window.defaultSoldTo,
            timestamp: product.timestamp,
        };
    });

    const processUrl = new URL(
        "/barcode/package-deal-process",
        window.location.origin
    );

    const res = await fetch(processUrl, {
        method: "POST",
        body: JSON.stringify({
            products: data,
        }),
        headers: {
            "Content-Type": "application/json",
        },
        credentials: "include",
    });

    if (res.ok) {
        await clearAll();
        showBootstrapToast({
            title: "Sistem",
            message:
                (await res.json())?.message ?? "Berhasil mengirim stok keluar",
            time: "baru saja",
        });
    }
}

// Terjual Harga Paket Usaha
async function sendPackageBusiness() {
    const products = await db.keluar.toArray();

    const data = products.map((product) => {
        return {
            barcode: product.barcode,
            price: product.price,
            sold_to: product?.sold_to ?? window.defaultSoldTo,
            timestamp: product.timestamp,
        };
    });

    const processUrl = new URL(
        "/barcode/package-business-process",
        window.location.origin
    );

    const res = await fetch(processUrl, {
        method: "POST",
        body: JSON.stringify({
            products: data,
        }),
        headers: {
            "Content-Type": "application/json",
        },
        credentials: "include",
    });

    if (res.ok) {
        await clearAll();
        showBootstrapToast({
            title: "Sistem",
            message:
                (await res.json())?.message ?? "Berhasil mengirim stok keluar",
            time: "baru saja",
        });
    }
}

// Terjual Harga Pre Order
async function sendPreOrder() {
    const products = await db.keluar.toArray();

    const data = products.map((product) => {
        return {
            barcode: product.barcode,
            price: product.price,
            sold_to: product?.sold_to ?? window.defaultSoldTo,
            timestamp: product.timestamp,
        };
    });

    const processUrl = new URL(
        "/barcode/pre-order-process",
        window.location.origin
    );

    const res = await fetch(processUrl, {
        method: "POST",
        body: JSON.stringify({
            products: data,
        }),
        headers: {
            "Content-Type": "application/json",
        },
        credentials: "include",
    });

    if (res.ok) {
        await clearAll();
        showBootstrapToast({
            title: "Sistem",
            message:
                (await res.json())?.message ?? "Berhasil mengirim stok keluar",
            time: "baru saja",
        });
    }
}

async function updateSoldTo(el) {
    const value = el.value ?? null;
    const productId = el?.getAttribute("data-product-id") ?? null;

    if (value == null || !productId) {
        return;
    }

    await db.keluar
        .where("id")
        .equals(productId)
        .modify((product) => {
            product.sold_to = value;
        });
}

async function updatePrice(el) {
    const value = el.value ?? null;
    const productId = el?.getAttribute("data-product-id") ?? null;

    if (value == null || !productId) {
        return;
    }

    await db.keluar
        .where("id")
        .equals(productId)
        .modify((product) => {
            const price = value.replace(/\D/g, "");
            console.log(price, productId);
            product.price = price;
        });
}

function formatRibuan(el) {
    // Simpan posisi kursor
    let start = el.selectionStart;
    let end = el.selectionEnd;

    // Hapus semua karakter non-angka
    let angka = el.value.replace(/\D/g, "");

    // Format ke ribuan
    el.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

    // Kembalikan posisi kursor
    el.setSelectionRange(start, end);
    updatePrice(el);
}

function finalizeRibuan(el) {
    // Jika kosong, tidak lakukan apa-apa
    if (!el.value) return;

    // Pastikan hanya angka yang tersimpan
    let angka = el.value.replace(/\D/g, "");
    el.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    updatePrice(el);
}

function debounceInput(el, callback, delay) {
    // Jika sebelumnya ada timer, hapus
    if (el.dataset.debounceTimer) {
        clearTimeout(el.dataset.debounceTimer);
    }

    // Simpan timer baru di dataset elemen
    el.dataset.debounceTimer = setTimeout(() => {
        callback(el);
        el.dataset.debounceTimer = null;
    }, delay);
}

window.updateSoldTo = updateSoldTo;
window.updatePrice = updatePrice;
window.finalizeRibuan = finalizeRibuan;
window.formatRibuan = formatRibuan;
window.debounceInput = debounceInput;
window.startScanning = startScanning;
window.removeProduct = removeProduct;
window.clearAll = clearAll;
window.send = send;
window.sendPackageDeal = sendPackageDeal;
window.sendPackageBusiness = sendPackageBusiness;
window.sendPreOrder = sendPreOrder;
