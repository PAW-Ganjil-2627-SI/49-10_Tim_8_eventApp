document.addEventListener("DOMContentLoaded", () => {
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    const springRemainder = (t, damping, frequency) =>
        Math.exp(-damping * t) *
        (Math.cos(frequency * t) + (damping / frequency) * Math.sin(frequency * t));

    // =========================================================================
    // 1. Mobile / Tablet Navigation Drawer + Sliding Nav Indicator (Rame)
    // =========================================================================
    const header = document.getElementById("site-header");
    const menuToggle = document.getElementById("mobile-menu-toggle");
    const headerMenu = document.getElementById("header-menu");
    const nav = document.getElementById("main-navigation");

    if (header && menuToggle && headerMenu) {
        const setMenuOpen = (isOpen) => {
            header.setAttribute("data-menu-open", isOpen ? "true" : "false");
            menuToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
            menuToggle.setAttribute("aria-label", isOpen ? "Tutup navigasi" : "Buka navigasi");
        };

        menuToggle.addEventListener("click", () => {
            setMenuOpen(header.getAttribute("data-menu-open") !== "true");
        });

        headerMenu.addEventListener("click", (event) => {
            if (event.target.closest("a, button")) setMenuOpen(false);
        });

        document.addEventListener("click", (event) => {
            if (header.getAttribute("data-menu-open") === "true" && !header.contains(event.target)) {
                setMenuOpen(false);
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && header.getAttribute("data-menu-open") === "true") {
                setMenuOpen(false);
                menuToggle.focus();
            }
        });
    }

    if (nav) {
        const links = Array.from(nav.querySelectorAll("a"));
        const indicator = nav.querySelector(".nav-indicator");
        const desktopNav = window.matchMedia("(min-width: 1025px)");
        let hoveredLink = null;

        const restingLink = () =>
            links.find((link) => link === document.activeElement) ||
            links.find((link) => link.classList.contains("active")) ||
            links[0];

        const positionIndicator = (target = hoveredLink || restingLink()) => {
            if (!desktopNav.matches || !indicator || !target) return;
            const bounds = target.getBoundingClientRect();
            const parent = nav.getBoundingClientRect();
            const lineWidth = indicator.offsetWidth || 28;
            const centered = bounds.left - parent.left + (bounds.width - lineWidth) / 2;
            const x = Math.max(0, Math.min(parent.width - lineWidth, centered));
            indicator.style.transform = `translate3d(${x.toFixed(2)}px,0,0)`;
            nav.dataset.indicatorReady = "true";
        };

        const activateLink = (target) => {
            links.forEach((item) => {
                const isActive = item === target;
                item.classList.toggle("active", isActive);
                if (isActive) item.setAttribute("aria-current", "location");
                else item.removeAttribute("aria-current");
            });
            positionIndicator(target);
        };

        links.forEach((link) => {
            link.addEventListener("pointerenter", () => {
                hoveredLink = link;
                positionIndicator(link);
            });
            link.addEventListener("focus", () => positionIndicator(link));
            link.addEventListener("click", () => activateLink(link));
        });

        nav.addEventListener("pointerleave", () => {
            hoveredLink = null;
            positionIndicator();
        });

        nav.addEventListener("focusout", () => {
            requestAnimationFrame(() => positionIndicator());
        });

        window.addEventListener("hashchange", () => {
            const matched = links.find((item) => item.hash === window.location.hash);
            if (matched) activateLink(matched);
        });

        desktopNav.addEventListener("change", () => {
            hoveredLink = null;
            positionIndicator();
        });

        if ("ResizeObserver" in window) {
            new ResizeObserver(() => positionIndicator()).observe(nav);
        }

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => positionIndicator());
        } else {
            positionIndicator();
        }
    }

    // =========================================================================
    // 2. Hero Entrance Choreography & 3D Spring Artwork (Exact Rame Profiles)
    // =========================================================================
    const hero = document.getElementById("hero-section");
    if (hero) {
        const heroProfiles = [
            { name: "star", x: 42, y: -106, arcX: -34, arcY: -12, roll: 30, pitch: -8, yaw: 12, scale: 0.74, damping: 7, frequency: 8, duration: 2300, delay: 380 },
            { name: "disc", x: -108, y: 80, arcX: -12, arcY: -32, roll: -22, pitch: 5, yaw: -10, scale: 0.86, damping: 7.2, frequency: 8.4, duration: 2400, delay: 460 },
            { name: "ring", x: 112, y: -34, arcX: 18, arcY: -42, roll: -34, pitch: 10, yaw: -14, scale: 0.78, damping: 7.2, frequency: 7.2, duration: 2500, delay: 540 },
            { name: "ticket", x: 114, y: 82, arcX: 12, arcY: -36, roll: 18, pitch: -9, yaw: 12, scale: 0.88, damping: 7.8, frequency: 7.3, duration: 2400, delay: 720 },
            { name: "orb", x: -18, y: 116, arcX: 32, arcY: 5, roll: 38, pitch: -6, yaw: 8, scale: 0.66, damping: 7.1, frequency: 10, duration: 2250, delay: 880 },
        ];

        const playHeroSpring = () => {
            if (reducedMotion.matches) return;
            const stage = hero.querySelector(".hero-stage");
            const compact = window.matchMedia("(max-width: 760px)").matches;
            const steps = compact ? 48 : 64;
            const travel = stage ? Math.max(0.5, Math.min(1.25, stage.clientWidth / 1000)) : 1;

            const animations = [];
            heroProfiles.forEach((profile) => {
                const img = hero.querySelector(`.hero-${profile.name}`);
                if (!img || typeof img.animate !== "function") return;
                const frames = [];
                for (let step = 0; step <= steps; step += 1) {
                    const t = step / steps;
                    if (step === steps) {
                        frames.push({ offset: 1, opacity: 1, transform: "none" });
                        continue;
                    }
                    const remaining = springRemainder(t, profile.damping, profile.frequency);
                    const progress = 1 - remaining;
                    const arc = 4 * progress * (1 - progress);
                    const x = (profile.x * remaining + profile.arcX * arc) * travel;
                    const y = (profile.y * remaining + profile.arcY * arc) * travel;
                    const angular = springRemainder(t, 6.6, profile.frequency * 0.78);
                    const scale = 1 - (1 - profile.scale) * springRemainder(t, 7.8, 7.2);
                    const fade = Math.min(t / 0.16, 1);
                    const roll = (profile.roll * angular).toFixed(3);
                    const transform = compact
                        ? `translate(${x.toFixed(3)}px,${y.toFixed(3)}px) rotate(${roll}deg) scale(${scale.toFixed(5)})`
                        : `translate3d(${x.toFixed(3)}px,${y.toFixed(3)}px,0) perspective(900px) rotateX(${(profile.pitch * angular).toFixed(3)}deg) rotateY(${(profile.yaw * angular).toFixed(3)}deg) rotateZ(${roll}deg) scale(${scale.toFixed(5)})`;
                    frames.push({
                        offset: t,
                        opacity: fade * fade * (3 - 2 * fade),
                        transform,
                    });
                }
                animations.push(
                    img.animate(frames, {
                        duration: profile.duration,
                        delay: profile.delay,
                        easing: "linear",
                        fill: "backwards",
                        iterations: 1,
                    })
                );
            });

            Promise.allSettled(animations.map((a) => a.finished)).then(() => {
                animations.forEach((a) => a.cancel());
            });
        };

        let heroStarted = false;
        const startHero = () => {
            if (heroStarted) return;
            heroStarted = true;
            requestAnimationFrame(() => {
                hero.classList.add("is-ready");
                hero.dataset.artReady = "true";
                playHeroSpring();
            });
        };

        if (reducedMotion.matches) {
            hero.classList.add("is-ready");
            hero.dataset.artReady = "true";
        } else {
            const fallbackTimer = window.setTimeout(startHero, 1400);
            const heroImgs = Array.from(hero.querySelectorAll("img")).map((img) =>
                typeof img.decode === "function" ? img.decode().catch(() => {}) : Promise.resolve()
            );
            const fontsReady = document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve();
            Promise.allSettled([fontsReady, ...heroImgs]).then(() => {
                window.clearTimeout(fallbackTimer);
                startHero();
            });
        }
    }

    // =========================================================================
    // 3. Scroll-Triggered Reveal & 3D Artwork Curves (Steps, FAQ, Creator, Cards)
    // =========================================================================
    const observeReveal = (element, attr, threshold, durationMs) => {
        if (!element) return;
        if (reducedMotion.matches || !("IntersectionObserver" in window)) {
            element.dataset[attr] = "done";
            return;
        }
        element.dataset[attr] = "ready";
        const observer = new IntersectionObserver(
            (entries) => {
                if (!entries.some((entry) => entry.isIntersecting && entry.intersectionRatio >= threshold)) return;
                element.dataset[attr] = "playing";
                observer.disconnect();
                if (durationMs) {
                    window.setTimeout(() => {
                        element.dataset[attr] = "done";
                    }, durationMs);
                }
            },
            { threshold, rootMargin: "0px 0px -20px 0px" }
        );
        observer.observe(element);
    };

    const stepsSection = document.getElementById("cara-daftar");
    observeReveal(stepsSection, "entrance", 0.12, 1700);

    const eventsHeading = document.getElementById("events-title");
    observeReveal(eventsHeading, "reveal", 0.1, 1000);

    const faqSection = document.getElementById("faq");
    if (faqSection) {
        observeReveal(faqSection.querySelector(".faq-copy"), "reveal", 0.12, 1100);
        const faqRows = Array.from(faqSection.querySelectorAll("details"));
        faqRows.forEach((row, index) => {
            row.style.setProperty("--faq-delay", `${(index % 3) * 65}ms`);
            observeReveal(row, "reveal", 0.12, 950);
        });
    }

    const creatorSection = document.getElementById("kelola");
    if (creatorSection) {
        observeReveal(creatorSection.querySelector(".creator-copy"), "entrance", 0.15, 1300);
    }

    const revealCards = (cards, attrName) => {
        if (!cards.length) return;
        if (reducedMotion.matches || !("IntersectionObserver" in window)) {
            cards.forEach((card) => { card.dataset[attrName] = "done"; });
            return;
        }
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const card = entry.target;
                    card.dataset[attrName] = "playing";
                    observer.unobserve(card);
                    window.setTimeout(() => { card.dataset[attrName] = "done"; }, 800);
                });
            },
            { threshold: 0.1, rootMargin: "0px 0px -20px 0px" }
        );
        cards.forEach((card) => {
            card.dataset[attrName] = "ready";
            observer.observe(card);
        });
    };

    revealCards(Array.from(document.querySelectorAll(".event-card")), "reveal");
    revealCards(Array.from(document.querySelectorAll(".speaker-card")), "reveal");
    revealCards(Array.from(document.querySelectorAll(".ticket-card")), "reveal");

    // 3D Artwork Curves (Steps 1-3, FAQ Bubble, Creator Megaphone/Ticket/Star)
    const artworkProfiles = [
        { selector: ".step-list li:nth-child(1) .step-art", from: [-34, 28], bend: [-20, -34, 12, -7], roll: -36, bank: 15, pitch: 8, yaw: -18, scale: 0.78, damping: 7.2, frequency: 7.4, duration: 1950, delay: 60 },
        { selector: ".step-list li:nth-child(2) .step-art", from: [30, 18], bend: [16, -28, -8, -8], roll: 24, bank: -14, pitch: 15, yaw: -62, scale: 0.74, damping: 7, frequency: 7.1, duration: 2100, delay: 140 },
        { selector: ".step-list li:nth-child(3) .step-art", from: [-52, 38], bend: [-24, 30, 26, -24], roll: -27, bank: 19, pitch: -10, yaw: 14, scale: 0.76, damping: 7.4, frequency: 6.8, duration: 2200, delay: 220 },
        { selector: ".faq-art", from: [18, 30], bend: [-20, 20, -14, -12], roll: 22, bank: -17, pitch: 12, yaw: -38, scale: 0.76, damping: 6.9, frequency: 7.8, duration: 2250, delay: 160 },
        { selector: ".creator-megaphone", mode: "announce", duration: 2400, delay: 100 },
        { selector: ".creator-ticket", from: [26, 38], bend: [-12, 10, 10, -10], roll: -28, bank: 18, pitch: 12, yaw: -44, scale: 0.7, damping: 7.3, frequency: 7.6, duration: 2150, delay: 240 },
        { selector: ".creator-star", from: [-20, 28], bend: [-24, -12, 12, -8], roll: -42, bank: 16, pitch: -8, yaw: 20, scale: 0.62, damping: 7, frequency: 8.1, duration: 2050, delay: 340 },
    ];

    const buildArtworkFrames = (profile) => {
        const compact = window.matchMedia("(max-width: 760px)").matches;
        const amplitude = compact ? 0.78 : 1;
        if (profile.mode === "announce") {
            const pose = (x, y, turn, roll, scale) =>
                `translate3d(${x * amplitude}%,${y * amplitude}%,0) perspective(900px) rotateY(${turn * amplitude}deg) rotateZ(${roll * amplitude}deg) scale(${1 + (scale - 1) * amplitude})`;
            return [
                { offset: 0, opacity: 0, transform: pose(18, 12, -46, 20, 0.88), easing: "cubic-bezier(.16,1,.3,1)" },
                { offset: 0.3, opacity: 1, transform: pose(0, -2, 10, -9, 1.015), easing: "cubic-bezier(.45,0,.2,1)" },
                { offset: 0.47, opacity: 1, transform: pose(0, 0, -4, 2, 1), easing: "ease-in-out" },
                { offset: 0.58, opacity: 1, transform: pose(-1, 0, 1, -4, 1.025), easing: "ease-in-out" },
                { offset: 0.68, opacity: 1, transform: pose(1, 0.5, -2, 3, 0.997), easing: "ease-in-out" },
                { offset: 0.8, opacity: 1, transform: pose(-0.5, 0, 1, -1.5, 1.008), easing: "ease-in-out" },
                { offset: 1, opacity: 1, transform: "none" },
            ];
        }

        const samples = compact ? 32 : 48;
        const frames = [];
        for (let i = 0; i <= samples; i += 1) {
            const t = i / samples;
            if (i === samples) {
                frames.push({ offset: 1, opacity: 1, transform: "none" });
                continue;
            }
            const u = 1 - springRemainder(t, profile.damping, profile.frequency);
            const v = 1 - u;
            const x = (v ** 3 * profile.from[0] + 3 * v * v * u * profile.bend[0] + 3 * v * u * u * profile.bend[2]) * amplitude;
            const y = (v ** 3 * profile.from[1] + 3 * v * v * u * profile.bend[1] + 3 * v * u * u * profile.bend[3]) * amplitude;
            const angular = springRemainder(t, 6.4, profile.frequency * 0.83);
            const roll = (profile.roll * angular + profile.bank * 4 * u * (1 - u)) * amplitude;
            const scale = 1 - (1 - profile.scale) * springRemainder(t, 7.5, 7.2);
            const fade = Math.min(1, t / 0.17);
            frames.push({
                offset: t,
                opacity: fade * fade * (3 - 2 * fade),
                transform: `translate3d(${x.toFixed(3)}%,${y.toFixed(3)}%,0) perspective(720px) rotateX(${(profile.pitch * angular * amplitude).toFixed(3)}deg) rotateY(${(profile.yaw * angular * amplitude).toFixed(3)}deg) rotateZ(${roll.toFixed(3)}deg) scale(${scale.toFixed(5)})`,
            });
        }
        return frames;
    };

    artworkProfiles.forEach((profile) => {
        const frame = document.querySelector(profile.selector);
        const img = frame ? frame.querySelector("img") : null;
        if (!frame || !img) return;
        if (reducedMotion.matches || typeof img.animate !== "function" || !("IntersectionObserver" in window)) {
            frame.dataset.artMotion = "done";
            return;
        }
        frame.dataset.artMotion = "ready";
        let started = false;
        const obs = new IntersectionObserver(
            (entries) => {
                if (started || !entries.some((e) => e.isIntersecting && e.intersectionRatio >= 0.18)) return;
                started = true;
                obs.disconnect();
                const decode = typeof img.decode === "function" ? img.decode().catch(() => {}) : Promise.resolve();
                decode.then(() => {
                    frame.dataset.artMotion = "playing";
                    const anim = img.animate(buildArtworkFrames(profile), {
                        duration: profile.duration,
                        delay: profile.delay,
                        easing: "linear",
                        fill: "backwards",
                        iterations: 1,
                    });
                    anim.finished.then(
                        () => { frame.dataset.artMotion = "done"; anim.cancel(); },
                        () => { frame.dataset.artMotion = "done"; }
                    );
                });
            },
            { threshold: 0.18, rootMargin: "0px 0px -16px 0px" }
        );
        obs.observe(frame);
    });

    // =========================================================================
    // 4. Sliding Category Filter Pill + Live Search (Rame CategoryIndicator)
    // =========================================================================
    const searchInput = document.getElementById("event-search");
    const filterGroup = document.getElementById("event-filters");
    const filterButtons = Array.from(document.querySelectorAll("[data-category-filter]"));
    const filterIndicator = filterGroup ? filterGroup.querySelector(".filter-indicator") : null;
    const eventCards = Array.from(document.querySelectorAll("[data-event-card]"));
    const counterEl = document.getElementById("events-counter");
    const emptyEl = document.getElementById("events-empty");
    const resetBtn = document.getElementById("reset-event-filter");

    let activeCategory = "all";
    let hoveredFilterBtn = null;
    let filterAnim = null;

    const restingFilterBtn = () =>
        filterButtons.find((btn) => btn === document.activeElement) ||
        filterButtons.find((btn) => btn.classList.contains("selected")) ||
        filterButtons[0];

    const moveFilterIndicator = (target = hoveredFilterBtn || restingFilterBtn(), animate = true) => {
        if (!filterGroup || !filterIndicator || !target) return;
        const parent = filterGroup.getBoundingClientRect();
        const bounds = target.getBoundingClientRect();
        const current = filterIndicator.getBoundingClientRect();
        const x = bounds.left - parent.left;
        const y = bounds.top - parent.top;
        const fromX = current.left - parent.left;
        const fromY = current.top - parent.top;
        const width = bounds.width;
        const wasReady = filterGroup.dataset.indicatorReady === "true";

        if (filterAnim) filterAnim.cancel();
        filterButtons.forEach((btn) => btn.classList.toggle("indicator-target", btn === target));
        filterIndicator.style.width = `${width}px`;
        filterIndicator.style.height = `${bounds.height}px`;
        const finalTransform = `translate3d(${x}px,${y}px,0)`;
        filterIndicator.style.transform = finalTransform;
        filterGroup.dataset.indicatorReady = "true";

        if (
            !animate ||
            !wasReady ||
            reducedMotion.matches ||
            typeof filterIndicator.animate !== "function" ||
            (Math.abs(x - fromX) < 0.5 && Math.abs(y - fromY) < 0.5)
        ) {
            return;
        }

        const direction = x >= fromX ? 1 : -1;
        filterAnim = filterIndicator.animate(
            [
                { transform: `translate3d(${fromX}px,${fromY}px,0) scaleX(${(current.width || width) / width})`, offset: 0 },
                { transform: `translate3d(${fromX + (x - fromX) * 0.72}px,${fromY + (y - fromY) * 0.72}px,0) skewX(${-direction * 16}deg) scaleX(1.12)`, offset: 0.42 },
                { transform: `translate3d(${x + direction * 2}px,${y}px,0) skewX(${direction * 5}deg) scaleX(0.98)`, offset: 0.78 },
                { transform: finalTransform, offset: 1 },
            ],
            { duration: 500, easing: "cubic-bezier(.22,.8,.28,1)" }
        );
    };

    if (filterGroup && filterIndicator) {
        const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)");
        filterButtons.forEach((btn) => {
            btn.addEventListener("pointerenter", () => {
                if (!finePointer.matches) return;
                hoveredFilterBtn = btn;
                moveFilterIndicator(btn, true);
            });
            btn.addEventListener("focus", () => moveFilterIndicator(btn, true));
        });
        filterGroup.addEventListener("pointerleave", () => {
            hoveredFilterBtn = null;
            moveFilterIndicator(restingFilterBtn(), true);
        });
        filterGroup.addEventListener("focusout", () => {
            requestAnimationFrame(() => {
                if (!hoveredFilterBtn) moveFilterIndicator(restingFilterBtn(), true);
            });
        });
        if ("ResizeObserver" in window) {
            new ResizeObserver(() => moveFilterIndicator(hoveredFilterBtn || restingFilterBtn(), false)).observe(filterGroup);
        }
        moveFilterIndicator(restingFilterBtn(), false);
    }

    const applyEventFilters = () => {
        if (!eventCards.length) return;
        const keyword = (searchInput ? searchInput.value : "").trim().toLowerCase();
        let visibleCount = 0;

        eventCards.forEach((card) => {
            const cardCat = (card.getAttribute("data-category") || "").toLowerCase();
            const cardSearchText = (card.getAttribute("data-title") || "").toLowerCase();
            const matchCategory = activeCategory === "all" || cardCat === activeCategory.toLowerCase();
            const matchKeyword = keyword === "" || cardSearchText.includes(keyword);
            const show = matchCategory && matchKeyword;
            card.hidden = !show;
            if (show) {
                card.dataset.reveal = "done";
                visibleCount += 1;
            }
        });

        if (counterEl) counterEl.textContent = `Menampilkan ${visibleCount} agenda`;
        if (emptyEl) emptyEl.hidden = visibleCount > 0;
    };

    filterButtons.forEach((btn) => {
        btn.addEventListener("click", () => {
            activeCategory = btn.getAttribute("data-category-filter") || "all";
            filterButtons.forEach((item) => {
                const isSelected = item === btn;
                item.classList.toggle("selected", isSelected);
                item.setAttribute("aria-pressed", isSelected ? "true" : "false");
            });
            moveFilterIndicator(btn, true);
            applyEventFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener("input", applyEventFilters);
    }

    if (resetBtn) {
        resetBtn.addEventListener("click", () => {
            activeCategory = "all";
            if (searchInput) searchInput.value = "";
            filterButtons.forEach((item) => {
                const isAll = item.getAttribute("data-category-filter") === "all";
                item.classList.toggle("selected", isAll);
                item.setAttribute("aria-pressed", isAll ? "true" : "false");
            });
            moveFilterIndicator(restingFilterBtn(), true);
            applyEventFilters();
        });
    }

    // =========================================================================
    // 5. Event Detail Syllabus Modal
    // =========================================================================
    const modal = document.getElementById("event-detail-modal");
    const modalTitle = document.getElementById("modal-event-title");
    const modalCategory = document.getElementById("modal-event-category");
    const modalDuration = document.getElementById("modal-event-duration");
    const modalLocation = document.getElementById("modal-event-location");
    const modalDate = document.getElementById("modal-event-date");
    const modalDescription = document.getElementById("modal-event-description");
    const modalSyllabus = document.getElementById("modal-event-syllabus");
    let lastModalTrigger = null;

    const closeModal = (restoreFocus = true) => {
        if (!modal || modal.hidden) return;
        modal.hidden = true;
        document.body.style.overflow = "";
        if (restoreFocus && lastModalTrigger) {
            lastModalTrigger.focus();
        }
        lastModalTrigger = null;
    };

    if (modal) {
        document.querySelectorAll("[data-open-event-modal]").forEach((trigger) => {
            trigger.addEventListener("click", () => {
                const card = trigger.closest("[data-event-card]");
                if (!card) return;
                lastModalTrigger = trigger;
                const category = card.getAttribute("data-modal-category") || "Workshop";

                if (modalTitle) modalTitle.textContent = card.getAttribute("data-modal-title") || "";
                if (modalCategory) {
                    modalCategory.textContent = category;
                    modalCategory.className = `badge-pill ${category.toLowerCase() === "teknologi" ? "badge-tech" : "badge-biz"}`;
                }
                if (modalDuration) modalDuration.textContent = card.getAttribute("data-modal-duration") || "-";
                if (modalLocation) modalLocation.textContent = card.getAttribute("data-modal-location") || "Lokasi menyusul";
                if (modalDate) modalDate.textContent = card.getAttribute("data-modal-date") || "Jadwal menyusul";
                if (modalDescription) modalDescription.textContent = card.getAttribute("data-modal-description") || "";
                if (modalSyllabus) modalSyllabus.textContent = card.getAttribute("data-modal-syllabus") || "-";

                modal.hidden = false;
                document.body.style.overflow = "hidden";
                const closeBtn = modal.querySelector(".event-modal-close");
                if (closeBtn) closeBtn.focus();
            });
        });

        modal.querySelectorAll("[data-close-event-modal]").forEach((closer) => {
            closer.addEventListener("click", () => {
                const isAnchorNav = closer.tagName === "A";
                closeModal(!isAnchorNav);
            });
        });

        modal.addEventListener("click", (event) => {
            if (event.target === modal) closeModal(true);
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && !modal.hidden) closeModal(true);
        });
    }

    // =========================================================================
    // 6. Smooth Rame FAQ Accordion (Height + Answer Web Animations)
    // =========================================================================
    if (faqSection) {
        const faqStates = Array.from(faqSection.querySelectorAll("details")).map((item) => ({
            item,
            summary: item.querySelector("summary"),
            answer: item.querySelector(".faq-answer"),
            expanded: item.open,
            heightAnim: null,
            answerAnim: null,
        }));

        const settleFaq = (state) => {
            state.item.open = state.expanded;
            if (state.heightAnim) state.heightAnim.cancel();
            if (state.answerAnim) state.answerAnim.cancel();
            state.heightAnim = null;
            state.answerAnim = null;
            state.item.style.removeProperty("overflow");
        };

        const setFaqExpanded = (state, expanded) => {
            if (!state.summary || !state.answer) return;
            const fromHeight = state.item.getBoundingClientRect().height;
            const startAnswer = state.answerAnim
                ? {
                    opacity: getComputedStyle(state.answer).opacity,
                    transform: getComputedStyle(state.answer).transform,
                }
                : {
                    opacity: expanded ? 0 : 1,
                    transform: expanded ? "translateY(-6px)" : "none",
                };

            if (state.heightAnim) state.heightAnim.cancel();
            if (state.answerAnim) state.answerAnim.cancel();

            state.expanded = expanded;
            state.item.dataset.expanded = String(expanded);
            state.summary.setAttribute("aria-expanded", String(expanded));

            if (reducedMotion.matches || typeof state.item.animate !== "function") {
                settleFaq(state);
                return;
            }

            state.item.open = true;
            const borders = state.item.offsetHeight - state.item.clientHeight;
            const toHeight = expanded ? state.item.offsetHeight : state.summary.offsetHeight + borders;
            state.item.style.overflow = "hidden";

            const anim = state.item.animate(
                [{ height: `${fromHeight}px` }, { height: `${toHeight}px` }],
                { duration: expanded ? 420 : 340, easing: "cubic-bezier(.22,1,.36,1)", fill: "both" }
            );
            state.heightAnim = anim;
            state.answerAnim = state.answer.animate(
                [
                    startAnswer,
                    { opacity: expanded ? 1 : 0, transform: expanded ? "none" : "translateY(-4px)" },
                ],
                { duration: expanded ? 300 : 220, delay: expanded ? 45 : 0, easing: "ease-out", fill: "both" }
            );

            anim.finished.then(
                () => { if (state.heightAnim === anim) settleFaq(state); },
                () => {}
            );
        };

        faqStates.forEach((state) => {
            if (!state.summary) return;
            state.item.removeAttribute("name");
            state.item.dataset.expanded = String(state.expanded);
            state.summary.setAttribute("aria-expanded", String(state.expanded));

            state.summary.addEventListener("click", (event) => {
                event.preventDefault();
                state.item.dataset.reveal = "done";
                const nextExpanded = !state.expanded;
                if (nextExpanded) {
                    faqStates.forEach((other) => {
                        if (other !== state && other.expanded) setFaqExpanded(other, false);
                    });
                }
                setFaqExpanded(state, nextExpanded);
            });
        });
    }
});
