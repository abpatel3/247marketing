import $ from "./jquery-global";
import slickFactory from "slick-carousel";
import AOS from "aos";
import "emoji-picker-element";
import QRCode from "qrcode";

window.generateQrSvg = (text, color = "#003b52") =>
    QRCode.toString(text, {
        type: "svg",
        margin: 1,
        errorCorrectionLevel: "H",
        color: {
            dark: color,
            light: "#ffffff",
        },
    });

if (typeof slickFactory === "function") {
    slickFactory(window, $);
}

document.addEventListener("DOMContentLoaded", () => {
    const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    // Initialize AOS
    AOS.init({
        duration: 650,
        easing: "ease-out-cubic",
        once: true,
        offset: 50,
        disable: prefersReducedMotion,
    });

    // Industries Slick Slider
    const $industriesSlider = $(".industries-slider");
    if ($industriesSlider.length) {
        $industriesSlider.slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 600,
            variableWidth: true,
            centerMode: true,
            slidesToScroll: 1,
            autoplay: !prefersReducedMotion,
            autoplaySpeed: 3500,
            pauseOnHover: true,
            swipeToSlide: true,
            touchThreshold: 10,
            responsive: [
                {
                    breakpoint: 640,
                    settings: {
                        variableWidth: false,
                        centerMode: false,
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: true,
                    },
                },
            ],
        });
    }

    // Testimonials Slick Slider
    const $testimonialsSlider = $(".testimonials-slider");
    if ($testimonialsSlider.length) {
        $testimonialsSlider.slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 600,
            variableWidth: true,
            centerMode: true,
            initialSlide: 1,
            slidesToScroll: 1,
            autoplay: !prefersReducedMotion,
            autoplaySpeed: 4200,
            pauseOnHover: true,
            swipeToSlide: true,
            touchThreshold: 10,
            responsive: [
                {
                    breakpoint: 640,
                    settings: {
                        variableWidth: false,
                        centerMode: false,
                        initialSlide: 0,
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: true,
                    },
                },
            ],
        });
    }

    // Why 24x7 Page Testimonials Slick Slider
    const $whyTestimonialsSlider = $(".why-testimonials-slider");
    if ($whyTestimonialsSlider.length) {
        $whyTestimonialsSlider.slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 600,
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: !prefersReducedMotion,
            autoplaySpeed: 4000,
            pauseOnHover: true,
            swipeToSlide: true,
            touchThreshold: 10,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                    },
                },
                {
                    breakpoint: 640,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: true,
                    },
                },
            ],
        });
    }

    // Solutions Pages Ready-to-Use Bots Slick Slider (3 full slides + ~20% peek of 4th)
    $(".solution-bots-slider").each(function () {
        const $slider = $(this);

        $slider.slick({
            dots: false,
            arrows: false,
            infinite: false,
            speed: 550,
            slidesToShow: 3.2,
            slidesToScroll: 1,
            autoplay: !prefersReducedMotion,
            autoplaySpeed: 3800,
            pauseOnHover: true,
            swipeToSlide: true,
            touchThreshold: 10,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2.2,
                        slidesToScroll: 1,
                    },
                },
                {
                    breakpoint: 640,
                    settings: {
                        slidesToShow: 1.15,
                        slidesToScroll: 1,
                    },
                },
            ],
        });

        $slider.on("afterChange", function (_event, slick, currentSlide) {
            if (currentSlide >= slick.slideCount - Math.floor(slick.options.slidesToShow)) {
                setTimeout(() => {
                    $slider.slick("slickGoTo", 0);
                }, 3800);
            }
        });
    });

    // Mobile Menu Toggle
    const mobileToggle = document.getElementById("mobile-menu-toggle");
    const mobileMenu = document.getElementById("mobile-menu");
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener("click", () => {
            const isOpen = !mobileMenu.classList.contains("hidden");
            mobileMenu.classList.toggle("hidden", isOpen);
            mobileToggle.setAttribute("aria-expanded", String(!isOpen));
        });
    }

    // Desktop Nav Dropdowns (hover + click)
    document.querySelectorAll("[data-dropdown-toggle]").forEach((btn) => {
        const targetId = btn.getAttribute("data-dropdown-toggle");
        const panel = document.getElementById(targetId);
        const wrapper = btn.closest("li");
        if (!panel) return;

        let closeTimer = null;

        const closeAll = () => {
            document
                .querySelectorAll("[data-dropdown-panel]")
                .forEach((p) => p.classList.add("hidden"));
            document
                .querySelectorAll("[data-dropdown-toggle]")
                .forEach((b) => b.setAttribute("aria-expanded", "false"));
        };

        const openPanel = () => {
            if (closeTimer) {
                clearTimeout(closeTimer);
                closeTimer = null;
            }
            closeAll();
            panel.classList.remove("hidden");
            btn.setAttribute("aria-expanded", "true");
        };

        const scheduleClose = () => {
            closeTimer = setTimeout(() => {
                panel.classList.add("hidden");
                btn.setAttribute("aria-expanded", "false");
            }, 140);
        };

        if (wrapper) {
            wrapper.addEventListener("mouseenter", openPanel);
            wrapper.addEventListener("mouseleave", scheduleClose);
        }

        btn.addEventListener("click", (e) => {
            e.stopPropagation();
            const willOpen = panel.classList.contains("hidden");
            closeAll();
            if (willOpen) {
                panel.classList.remove("hidden");
                btn.setAttribute("aria-expanded", "true");
            }
        });
    });

    document.addEventListener("click", () => {
        document
            .querySelectorAll("[data-dropdown-panel]")
            .forEach((p) => p.classList.add("hidden"));
        document
            .querySelectorAll("[data-dropdown-toggle]")
            .forEach((b) => b.setAttribute("aria-expanded", "false"));
    });

    // FAQ Accordion
    document.querySelectorAll("[data-faq-trigger]").forEach((trigger) => {
        trigger.addEventListener("click", () => {
            const item = trigger.closest("[data-faq-item]");
            const content = item?.querySelector("[data-faq-content]");
            const icon = item?.querySelector("[data-faq-icon]");
            if (!content) return;

            const isOpen = !content.classList.contains("hidden");
            // Close all others for clean single-open accordion
            document.querySelectorAll("[data-faq-item]").forEach((other) => {
                if (other !== item) {
                    other
                        .querySelector("[data-faq-content]")
                        ?.classList.add("hidden");
                    other
                        .querySelector("[data-faq-trigger]")
                        ?.setAttribute("aria-expanded", "false");
                    other
                        .querySelector("[data-faq-icon]")
                        ?.classList.remove("rotate-180");
                }
            });

            content.classList.toggle("hidden", isOpen);
            trigger.setAttribute("aria-expanded", String(!isOpen));
            icon?.classList.toggle("rotate-180", !isOpen);
        });
    });

    // Feature Cards Folder-File Sticky Stacking Depth
    const stackCards = Array.from(
        document.querySelectorAll("[data-stack-card]"),
    );
    const stackWrapper = document.getElementById("features-stack-wrapper");
    const featuresWatermark = document.getElementById("features-watermark");
    if (stackCards.length > 1 && !prefersReducedMotion) {
        let ticking = false;
        const updateStackCards = () => {
            ticking = false;
            if (window.innerWidth < 1024) {
                stackCards.forEach((card) => {
                    card.style.transform = "";
                    card.style.filter = "";
                });
                if (featuresWatermark) {
                    featuresWatermark.style.position = "";
                    featuresWatermark.style.top = "";
                    featuresWatermark.style.bottom = "";
                }
                return;
            }

            const baseTop = Math.max(96, (window.innerHeight - 560) / 2);

            if (stackWrapper && featuresWatermark) {
                const wrapperTop = stackWrapper.getBoundingClientRect().top;
                const lastCard = stackCards[stackCards.length - 1];
                const lastCardTop = lastCard.getBoundingClientRect().top;
                const lastStickyTop = baseTop + (stackCards.length - 1) * 5;

                if (wrapperTop > baseTop) {
                    // Before reaching Card 01
                    featuresWatermark.style.position = "absolute";
                    featuresWatermark.style.top = "0px";
                    featuresWatermark.style.bottom = "auto";
                } else if (lastCardTop <= lastStickyTop) {
                    // Card 10 has reached the end of the stack — lock watermark to bottom of Card 10 so both exit up together
                    featuresWatermark.style.position = "absolute";
                    featuresWatermark.style.top = "auto";
                    featuresWatermark.style.bottom = "0px";
                } else {
                    // Actively stacking Cards 01–10 — pin with zero-jitter fixed positioning
                    featuresWatermark.style.position = "fixed";
                    featuresWatermark.style.top = `${baseTop}px`;
                    featuresWatermark.style.bottom = "auto";
                }
            }

            // Calculate how far each card j has progressed into its sticky slot
            const stickProgress = stackCards.map((card, j) => {
                if (j === 0) return 0;
                const stickyTopJ = baseTop + j * 5;
                const rectJ = card.getBoundingClientRect();
                const cardHeight = card.offsetHeight || 560;
                return Math.min(
                    1,
                    Math.max(0, 1 - (rectJ.top - stickyTopJ) / cardHeight),
                );
            });

            stackCards.forEach((card, i) => {
                let coveredDepth = 0;
                for (let j = i + 1; j < stackCards.length; j++) {
                    coveredDepth += stickProgress[j];
                }

                if (coveredDepth <= 0) {
                    card.style.transform = "scale(1)";
                    card.style.filter = "";
                    return;
                }

                // Each layer further back shrinks by 2% and dims slightly
                const scale = Math.max(0.8, 1 - coveredDepth * 0.02);
                const brightness = Math.max(0.86, 1 - coveredDepth * 0.015);
                card.style.transform = `scale(${scale.toFixed(4)})`;
                card.style.filter = `brightness(${brightness.toFixed(3)})`;
            });
        };

        let isAutoSnapping = false;
        let snapTimer = null;
        let scrollStartY = window.scrollY;
        let isScrollingActive = false;

        const getCardTargetScrollPositions = () => {
            if (!stackWrapper) return [];
            const listEl = stackWrapper.querySelector(":scope > div:last-child");
            const gap = listEl
                ? parseFloat(getComputedStyle(listEl).rowGap) || 64
                : 64;
            const baseTop = Math.max(96, (window.innerHeight - 560) / 2);
            const wrapperDocTop =
                stackWrapper.getBoundingClientRect().top + window.scrollY;

            const targets = [];
            let accOffset = 0;
            stackCards.forEach((card, i) => {
                const stickyTopI = baseTop + i * 5;
                targets.push(wrapperDocTop + accOffset - stickyTopI);
                accOffset += (card.offsetHeight || 560) + gap;
            });
            return targets;
        };

        const smoothScrollTo = (targetY, duration = 520) => {
            const startY = window.scrollY;
            const diff = targetY - startY;
            if (Math.abs(diff) < 2) return;

            isAutoSnapping = true;
            const startTime = performance.now();
            const easeOutQuart = (t) => 1 - Math.pow(1 - t, 4);

            const step = (now) => {
                const elapsed = now - startTime;
                const t = Math.min(1, elapsed / duration);
                const nextY = startY + diff * easeOutQuart(t);
                window.scrollTo({ top: nextY, behavior: "instant" });
                updateStackCards();

                if (t < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    isAutoSnapping = false;
                }
            };
            window.requestAnimationFrame(step);
        };

        const getNearestCardIndex = (targets, currentY) => {
            let idx = 0;
            let minDist = Math.abs(currentY - targets[0]);
            for (let i = 1; i < targets.length; i++) {
                const dist = Math.abs(currentY - targets[i]);
                if (dist < minDist) {
                    minDist = dist;
                    idx = i;
                }
            }
            return idx;
        };

        window.addEventListener(
            "wheel",
            (e) => {
                if (window.innerWidth < 1024 || Math.abs(e.deltaY) < 4) return;

                if (isAutoSnapping) {
                    e.preventDefault();
                    return;
                }

                const targets = getCardTargetScrollPositions();
                if (!targets.length) return;

                const currentY = window.scrollY;
                const firstY = targets[0];
                const lastY = targets[targets.length - 1];

                // Outside the stacked cards zone -> let normal page scroll work freely
                if (currentY < firstY - 24 || currentY > lastY + 24) return;

                const currentIdx = getNearestCardIndex(targets, currentY);

                // Allow seamless exit at top of Card 01 or bottom of Card 10
                if (e.deltaY < 0 && currentIdx === 0 && currentY <= firstY + 8) {
                    return;
                }
                if (
                    e.deltaY > 0 &&
                    currentIdx === targets.length - 1 &&
                    currentY >= lastY - 8
                ) {
                    return;
                }

                e.preventDefault();
                const nextIdx =
                    e.deltaY > 0
                        ? Math.min(targets.length - 1, currentIdx + 1)
                        : Math.max(0, currentIdx - 1);
                smoothScrollTo(targets[nextIdx], 520);
            },
            { passive: false },
        );

        const onScroll = () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateStackCards);
            }
        };

        window.addEventListener("scroll", onScroll, { passive: true });
        window.addEventListener("resize", onScroll, { passive: true });
        updateStackCards();
    }

    // Refresh AOS after Slick initializes
    setTimeout(() => AOS.refresh(), 200);
});
