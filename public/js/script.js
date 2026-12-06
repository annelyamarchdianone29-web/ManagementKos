(function () {
    "use strict";

    /* ---------------------------------------------------------------------
       Ikon (SVG inline)
       --------------------------------------------------------------------- */
    var ICONS = {
        question:
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>',
        warning:
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
        success:
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m8 12.5 3 3 5-6"/></svg>',
        error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>',
        info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>',
    };

    var DANGER_WORDS = /nonaktifkan|hapus|batalkan|delete/i;

    function el(tag, className, html) {
        var node = document.createElement(tag);
        if (className) node.className = className;
        if (html != null) node.innerHTML = html;
        return node;
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (c) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;",
            }[c];
        });
    }

    /* =====================================================================
       1. POP-UP KONFIRMASI
       ===================================================================== */
    var openModal = null; // hanya satu pop-up pada satu waktu

    /**
     * konfirmasi({ message, title, okText, cancelText, danger }) -> Promise<boolean>
     */
    function konfirmasi(opts) {
        opts = opts || {};
        if (openModal) openModal.close(false);

        return new Promise(function (resolve) {
            var danger =
                opts.danger != null
                    ? opts.danger
                    : DANGER_WORDS.test(opts.message || "");
            var previousFocus = document.activeElement;

            var backdrop = el("div", "kos-modal-backdrop");
            var box = el(
                "div",
                "kos-modal" + (danger ? " kos-modal--danger" : ""),
            );
            box.setAttribute("role", "alertdialog");
            box.setAttribute("aria-modal", "true");
            box.setAttribute("aria-labelledby", "kos-modal-title");
            box.setAttribute("aria-describedby", "kos-modal-text");

            box.innerHTML =
                '<div class="kos-modal__bar" aria-hidden="true"><span class="kos-modal__dots">●●●</span></div>' +
                '<div class="kos-modal__body">' +
                '<div class="kos-modal__icon">' +
                (danger ? ICONS.warning : ICONS.question) +
                "</div>" +
                '<h2 class="kos-modal__title" id="kos-modal-title">' +
                escapeHtml(opts.title || "Konfirmasi") +
                "</h2>" +
                '<p class="kos-modal__text" id="kos-modal-text">' +
                escapeHtml(opts.message || "Lanjutkan tindakan ini?") +
                "</p>" +
                '<div class="kos-modal__actions">' +
                '<button type="button" class="btn btn-secondary" data-act="cancel">' +
                escapeHtml(opts.cancelText || "Batal") +
                "</button>" +
                '<button type="button" class="btn ' +
                (danger ? "btn-danger" : "btn-primary") +
                '" data-act="ok">' +
                escapeHtml(opts.okText || "Ya, lanjutkan") +
                "</button>" +
                "</div></div>";

            backdrop.appendChild(box);
            document.body.appendChild(backdrop);
            document.body.style.overflow = "hidden";

            var okBtn = box.querySelector('[data-act="ok"]');
            var cancelBtn = box.querySelector('[data-act="cancel"]');
            var closed = false;

            function close(result) {
                if (closed) return;
                closed = true;
                openModal = null;
                document.removeEventListener("keydown", onKey, true);
                backdrop.classList.remove("is-open");
                document.body.style.overflow = "";
                setTimeout(function () {
                    backdrop.remove();
                }, 200);
                if (previousFocus && previousFocus.focus) previousFocus.focus();
                resolve(result);
            }

            function onKey(e) {
                if (e.key === "Escape") {
                    e.preventDefault();
                    close(false);
                } else if (e.key === "Tab") {
                    // fokus tetap di dalam pop-up
                    e.preventDefault();
                    (document.activeElement === okBtn
                        ? cancelBtn
                        : okBtn
                    ).focus();
                }
            }

            backdrop.addEventListener("mousedown", function (e) {
                if (e.target === backdrop) close(false);
            });
            okBtn.addEventListener("click", function () {
                close(true);
            });
            cancelBtn.addEventListener("click", function () {
                close(false);
            });
            document.addEventListener("keydown", onKey, true);

            openModal = { close: close };

            // animasi masuk, fokus ke tombol aman (Batal) untuk tindakan berbahaya
            requestAnimationFrame(function () {
                backdrop.classList.add("is-open");
                (danger ? cancelBtn : okBtn).focus();
            });
        });
    }

    /**
     * Pasang konfirmasi ke semua <form data-pesan="...">.
     * Atribut inline onsubmit="return confirm(...)" dilepas supaya confirm() bawaan
     * browser tidak muncul dua kali.
     */
    function bindConfirmForms() {
        document
            .querySelectorAll("form[data-pesan], form[data-confirm]")
            .forEach(function (form) {
                form.removeAttribute("onsubmit");
                form.onsubmit = null;
            });

        document.addEventListener(
            "submit",
            function (e) {
                var form = e.target;
                if (!(form instanceof HTMLFormElement)) return;

                var pesan = form.dataset.pesan || form.dataset.confirm;
                if (!pesan) return;

                form.removeAttribute("onsubmit");
                form.onsubmit = null;

                // sudah disetujui lewat pop-up -> biarkan terkirim
                if (form.dataset.kosOk === "1") {
                    delete form.dataset.kosOk;
                    return;
                }

                e.preventDefault();
                e.stopPropagation();

                var submitter = e.submitter;
                konfirmasi({
                    message: pesan,
                    title: form.dataset.judul,
                    okText: form.dataset.ok,
                    danger:
                        form.dataset.bahaya != null
                            ? form.dataset.bahaya !== "false"
                            : undefined,
                }).then(function (ok) {
                    if (!ok) return;
                    form.dataset.kosOk = "1";
                    if (typeof form.requestSubmit === "function") {
                        submitter
                            ? form.requestSubmit(submitter)
                            : form.requestSubmit();
                    } else {
                        HTMLFormElement.prototype.submit.call(form);
                    }
                });
            },
            true,
        );
    }

    /* =====================================================================
       2. TOAST
       ===================================================================== */
    var toastStack = null;

    function getStack() {
        if (!toastStack) {
            toastStack = el("div", "kos-toast-stack");
            toastStack.setAttribute("aria-live", "polite");
            document.body.appendChild(toastStack);
        }
        return toastStack;
    }

    /**
     * toast(pesan, 'success' | 'error' | 'info', durasiMs)
     */
    function toast(message, type, duration) {
        type = type || "info";
        duration = duration || (type === "error" ? 7000 : 4500);

        var node = el("div", "kos-toast kos-toast--" + type);
        node.setAttribute("role", type === "error" ? "alert" : "status");
        node.innerHTML =
            '<span class="kos-toast__icon">' +
            (ICONS[type] || ICONS.info) +
            "</span>" +
            '<div class="kos-toast__msg">' +
            escapeHtml(message) +
            "</div>" +
            '<button type="button" class="kos-toast__close" aria-label="Tutup">&times;</button>' +
            '<span class="kos-toast__bar" style="animation-duration:' +
            duration +
            'ms"></span>';

        var timer = null;
        function dismiss() {
            clearTimeout(timer);
            node.classList.remove("is-in");
            node.classList.add("is-out");
            setTimeout(function () {
                node.remove();
            }, 300);
        }
        function start(ms) {
            timer = setTimeout(dismiss, ms);
        }

        node.querySelector(".kos-toast__close").addEventListener(
            "click",
            dismiss,
        );
        node.querySelector(".kos-toast__bar").addEventListener(
            "animationend",
            dismiss,
        );

        getStack().appendChild(node);
        requestAnimationFrame(function () {
            node.classList.add("is-in");
        });
        return node;
    }

    /** Ubah alert session di dalam .main-content menjadi toast. */
    function convertFlashAlerts() {
        document
            .querySelectorAll(".main-content > .alert")
            .forEach(function (alertEl) {
                var type = alertEl.classList.contains("alert-success")
                    ? "success"
                    : alertEl.classList.contains("alert-danger")
                      ? "error"
                      : "info";
                var text = alertEl.textContent.trim();
                if (!text) return;
                toast(text, type);
                alertEl.remove();
            });
    }

    /* =====================================================================
       3. BADGE STATUS
       ===================================================================== */
    var BADGES = {
        paid: "ok",
        unpaid: "bad",
        ready: "ok",
        "not ready": "neutral",
        active: "ok",
        "not active": "bad",
    };

    function decorateBadges() {
        document.querySelectorAll("table td").forEach(function (td) {
            var text = td.textContent.trim().toLowerCase();
            var kind = BADGES[text];
            if (!kind) return;

            // <td><span>Paid</span></td>  atau  <td>Ready</td>
            var span =
                td.children.length === 1 && td.children[0].tagName === "SPAN"
                    ? td.children[0]
                    : null;
            if (!span) {
                if (td.children.length) return;
                span = el("span", null, escapeHtml(td.textContent.trim()));
                td.textContent = "";
                td.appendChild(span);
            }
            span.classList.add("kos-badge", "kos-badge--" + kind);
        });
    }

    /* =====================================================================
       4. MENU AKTIF
       ===================================================================== */
    function markActiveNav() {
        var path = location.pathname.replace(/\/+$/, "") || "/";
        var best = null;

        document.querySelectorAll(".sidebar .nav-link").forEach(function (a) {
            var p =
                new URL(a.href, location.origin).pathname.replace(/\/+$/, "") ||
                "/";
            var match =
                path === p || (p !== "/" && path.indexOf(p + "/") === 0);
            if (match && (!best || p.length > best.len))
                best = { link: a, len: p.length };
        });

        if (best) {
            best.link.classList.add("active");
            best.link.setAttribute("aria-current", "page");
        }
    }

    /* =====================================================================
       5. DEKORASI Y2K (label judul, nama "jendela")
       ===================================================================== */
    function slug(text) {
        return (
            String(text || "")
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, "_")
                .replace(/^_+|_+$/g, "") || "kos"
        );
    }

    // maskot kecil (monitor jadul) untuk balon sapaan di dashboard
    var MASCOT =
        '<svg viewBox="0 0 96 96" fill="none" stroke="#551c25" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
        '<path d="M48 17V8"/><circle cx="48" cy="6" r="4.5" fill="#cf7382"/>' +
        '<rect x="10" y="17" width="76" height="58" rx="14" fill="#cda1a2"/>' +
        '<rect x="19" y="26" width="58" height="40" rx="8" fill="#f8e3e3"/>' +
        '<path d="M24 32c5-3 12-3 17-3" stroke="#fff" stroke-width="3" opacity=".8"/>' +
        '<circle cx="37" cy="44" r="4.2" fill="#551c25" stroke="none"/>' +
        '<circle cx="59" cy="44" r="4.2" fill="#551c25" stroke="none"/>' +
        '<circle cx="29" cy="54" r="4" fill="#cf7382" stroke="none" opacity=".85"/>' +
        '<circle cx="67" cy="54" r="4" fill="#cf7382" stroke="none" opacity=".85"/>' +
        '<path d="M41 54q7 8 14 0"/>' +
        '<rect x="36" y="75" width="24" height="7" fill="#795654"/>' +
        '<rect x="26" y="82" width="44" height="7" rx="3.5" fill="#cda1a2"/>' +
        "</svg>";

    function decorate() {
        var main = document.querySelector(".main-content");
        if (!main) return;

        // avatar bulat berisi huruf pertama nama user (menu samping)
        var info = document.querySelector(".sidebar .user-info");
        if (info && !info.querySelector(".kos-avatar")) {
            var nm = (info.querySelector("strong") || {}).textContent || "?";
            var av = el(
                "span",
                "kos-avatar",
                escapeHtml(nm.trim().charAt(0) || "?"),
            );
            av.setAttribute("aria-hidden", "true");
            info.insertBefore(av, info.firstChild);
        }

        // judul tab dan nama brand (supaya file Blade tidak perlu diubah)
        if (/inventaris barang/i.test(document.title))
            document.title = "Management Kos";
        var brand = document.querySelector(".sidebar .navbar-brand");
        if (brand && /management barang/i.test(brand.textContent))
            brand.textContent = "Management Kos";

        // dashboard: sapaan + satu kartu statistik (kartu Tunggakan disembunyikan)
        var greet = main.querySelector(":scope > h3.fw-bold");
        if (greet && main.querySelector(":scope > .row .card")) {
            main.classList.add("is-dashboard");
            main.querySelectorAll(':scope > .row > [class*="col-"]').forEach(
                function (col) {
                    if (/tunggakan/i.test(col.textContent))
                        col.style.display = "none";
                },
            );
            // "Selamat Datang!Nama" -> "Selamat Datang! Nama"
            greet.childNodes.forEach(function (n) {
                if (n.nodeType === 3)
                    n.textContent = n.textContent.replace(/!(?=\S)/, "! ");
            });
            if (!greet.querySelector(".kos-mascot")) {
                greet.insertBefore(
                    el("span", "kos-mascot", MASCOT),
                    greet.firstChild,
                );
            }
        }
    }

    /* =====================================================================
       Init
       ===================================================================== */
    function init() {
        bindConfirmForms();
        convertFlashAlerts();
        decorateBadges();
        markActiveNav();
        decorate();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }

    // Bisa dipakai dari script lain:  Kos.konfirmasi({...}).then(ok => ...)   /   Kos.toast('Tersimpan', 'success')
    window.Kos = { konfirmasi: konfirmasi, toast: toast };
})();
