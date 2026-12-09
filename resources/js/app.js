import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate as motionAnimate, inView as motionInView } from 'motion';
import * as THREE from 'three';

window.Alpine = Alpine;
gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const isMobileDevice = () => window.innerWidth < 768;

let lenisInstance = null;
let lenisRafTick = null;
let threeCleanup = null;
let pjaxInitialized = false;
let isNavigating = false;

function ensureLoaderBar() {
    let bar = document.getElementById('pjax-loader');
    if (!bar) {
        bar = document.createElement('div');
        bar.id = 'pjax-loader';
        document.documentElement.appendChild(bar);
    }
    return bar;
}

function setLoaderProgress(percent, active = true) {
    const bar = ensureLoaderBar();
    bar.style.width = `${percent}%`;
    bar.classList.toggle('active', active);
}

function initLucideIcons() {
    createIcons({ icons });
}

function cleanupPageEffects() {
    ScrollTrigger.getAll().forEach((trigger) => trigger.kill());

    if (lenisRafTick) {
        gsap.ticker.remove(lenisRafTick);
        lenisRafTick = null;
    }

    if (lenisInstance) {
        lenisInstance.destroy();
        lenisInstance = null;
        window.__lenis = null;
    }

    if (typeof threeCleanup === 'function') {
        threeCleanup();
        threeCleanup = null;
    }
}

function initSmoothScroll() {
    if (prefersReducedMotion()) return;

    lenisInstance = new Lenis({
        duration: 1.0,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });
    window.__lenis = lenisInstance;

    lenisInstance.on('scroll', ScrollTrigger.update);

    lenisRafTick = (time) => {
        if (lenisInstance) {
            lenisInstance.raf(time * 1000);
        }
    };

    gsap.ticker.add(lenisRafTick);
    gsap.ticker.lagSmoothing(0);
}

function initAnimations() {
    if (prefersReducedMotion()) return;

    document.querySelectorAll('[data-reveal-words]').forEach((el) => {
        if (el.dataset.wordsInitialized) return;
        el.dataset.wordsInitialized = 'true';

        const childNodes = Array.from(el.childNodes);
        const spans = [];

        el.innerHTML = '';
        childNodes.forEach((node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                const words = node.textContent.split(/(\s+)/);
                words.forEach((word) => {
                    if (word.trim() === '') {
                        el.appendChild(document.createTextNode(word));
                    } else {
                        const span = document.createElement('span');
                        span.className = 'inline-block';
                        span.textContent = word;
                        el.appendChild(span);
                        spans.push(span);
                    }
                });
            } else if (node.nodeType === Node.ELEMENT_NODE) {
                node.classList.add('inline-block');
                el.appendChild(node);
                spans.push(node);
            }
        });

        gsap.from(spans, {
            y: 24,
            opacity: 0,
            duration: 0.6,
            stagger: 0.045,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        });
    });

    document.querySelectorAll('[data-gsap-section]').forEach((section) => {
        gsap.from(section, {
            y: 28,
            opacity: 0,
            duration: 0.65,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: section,
                start: 'top 86%',
                once: true,
            },
        });
    });

    if (!isMobileDevice()) {
        document.querySelectorAll('[data-motion-card]').forEach((card, index) => {
            motionInView(
                card,
                () => {
                    motionAnimate(
                        card,
                        { opacity: [0, 1], y: [16, 0] },
                        { duration: 0.4, delay: Math.min(index * 0.05, 0.25) }
                    );
                },
                { amount: 0.1 }
            );
        });
    }
}

function initHeroThreeScene() {
    const container = document.getElementById('hero-three-canvas');
    if (!container || prefersReducedMotion()) return;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    } catch {
        return;
    }

    const width = container.clientWidth || 400;
    const height = container.clientHeight || 400;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, width / height, 0.1, 1000);
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    container.appendChild(renderer.domElement);

    const geometry = new THREE.IcosahedronGeometry(1.5, 0);
    const material = new THREE.MeshPhongMaterial({
        color: 0x6c63ff,
        flatShading: true,
        shininess: 100,
    });
    const emblem = new THREE.Mesh(geometry, material);
    scene.add(emblem);

    const light = new THREE.DirectionalLight(0xffffff, 1.1);
    light.position.set(1, 1, 1);
    scene.add(light);

    const ambientLight = new THREE.AmbientLight(0x404040, 1.2);
    scene.add(ambientLight);

    camera.position.z = 4;

    let mouseX = 0;
    let mouseY = 0;
    const onMouseMove = (e) => {
        mouseX = (e.clientX - window.innerWidth / 2) * 0.001;
        mouseY = (e.clientY - window.innerHeight / 2) * 0.001;
    };
    document.addEventListener('mousemove', onMouseMove, { passive: true });

    const onResize = () => {
        if (!container) return;
        const w = container.clientWidth || 400;
        const h = container.clientHeight || 400;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    };
    window.addEventListener('resize', onResize, { passive: true });

    let frameId = null;
    const animateLoop = () => {
        frameId = requestAnimationFrame(animateLoop);
        emblem.rotation.y += 0.008 + (mouseX - emblem.rotation.y) * 0.05;
        emblem.rotation.x += 0.004 + (mouseY - emblem.rotation.x) * 0.05;
        renderer.render(scene, camera);
    };
    animateLoop();

    threeCleanup = () => {
        if (frameId) cancelAnimationFrame(frameId);
        document.removeEventListener('mousemove', onMouseMove);
        window.removeEventListener('resize', onResize);
        geometry.dispose();
        material.dispose();
        renderer.dispose();
        if (renderer.domElement && renderer.domElement.parentNode === container) {
            container.removeChild(renderer.domElement);
        }
    };
}

function focusAndScrollToFirstError() {
    const firstError = document.querySelector('.is-invalid, [aria-invalid="true"]');
    if (!firstError) return false;

    // Activate any hidden Alpine tab/modal marked with data-error-reveal
    const modalOrTab = firstError.closest('[data-error-tab]');
    if (modalOrTab && modalOrTab.dataset.errorTab) {
        window.dispatchEvent(new CustomEvent('activate-error-tab', { detail: modalOrTab.dataset.errorTab }));
    }

    setTimeout(() => {
        firstError.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'center' });
        try {
            firstError.focus({ preventScroll: true });
        } catch {
            // ignore non-focusable elements
        }
    }, 80);

    return true;
}

function initPageEffects() {
    initLucideIcons();
    initSmoothScroll();
    initAnimations();
    initHeroThreeScene();
}

function showPjaxError(message) {
    const existing = document.getElementById('pjax-error-banner');
    if (existing) existing.remove();

    const banner = document.createElement('div');
    banner.id = 'pjax-error-banner';
    banner.className = 'fixed bottom-6 right-6 z-[70] neu-extruded-no-hover rounded-2xl px-5 py-4 flex items-center gap-3 bg-[#E0E5EC] text-sm font-bold text-red-500 animate-slide-up';
    banner.textContent = message;
    document.body.appendChild(banner);
    setTimeout(() => banner.remove(), 4500);
}

async function navigatePjax(url, { pushState = true, method = 'GET', body = null, restoreScroll = null } = {}) {
    if (isNavigating) return;
    isNavigating = true;
    setLoaderProgress(35, true);

    const currentScrollY = Math.round(
        lenisInstance && typeof lenisInstance.scroll === 'number'
            ? lenisInstance.scroll
            : (window.scrollY || document.documentElement.scrollTop || 0)
    );
    const preservedScroll = {
        x: window.scrollX || document.documentElement.scrollLeft || 0,
        y: currentScrollY,
    };

    if (lenisInstance && typeof lenisInstance.stop === 'function') {
        lenisInstance.stop();
    }

    if (pushState) {
        window.history.replaceState(
            {
                ...(window.history.state || {}),
                pjax: true,
                url: window.location.href,
                scrollX: preservedScroll.x,
                scrollY: preservedScroll.y,
            },
            '',
            window.location.href
        );
    }

    try {
        const headers = {
            'X-Requested-With': 'XMLHttpRequest',
            'X-Pjax': 'true',
            Accept: 'text/html, application/xhtml+xml',
        };

        const response = await fetch(url, {
            method,
            body,
            headers,
            credentials: 'same-origin',
            redirect: 'follow',
        });

        setLoaderProgress(75, true);

        const contentType = response.headers.get('content-type') || '';
        if (!contentType.includes('text/html')) {
            window.location.href = response.url || url;
            return;
        }

        const html = await response.text();
        const parser = new DOMParser();
        const nextDoc = parser.parseFromString(html, 'text/html');

        if (!nextDoc || !nextDoc.body) {
            window.location.href = url;
            return;
        }

        const desiredScroll =
            restoreScroll && typeof restoreScroll.y === 'number'
                ? { x: restoreScroll.x ?? 0, y: restoreScroll.y }
                : preservedScroll;

        cleanupPageEffects();

        if (window.Alpine && typeof window.Alpine.destroyTree === 'function') {
            window.Alpine.destroyTree(document.body);
        }
        delete document.body._x_dataStack;

        const prevMinHeight = document.documentElement.style.minHeight;
        document.documentElement.style.minHeight = `${Math.max(
            document.documentElement.scrollHeight,
            desiredScroll.y + window.innerHeight
        )}px`;

        document.title = nextDoc.title || document.title;
        document.body.className = nextDoc.body.className;
        const xDataAttr = nextDoc.body.getAttribute('x-data');
        if (xDataAttr !== null) {
            document.body.setAttribute('x-data', xDataAttr);
        } else {
            document.body.removeAttribute('x-data');
        }

        document.body.innerHTML = nextDoc.body.innerHTML;

        const targetUrl = response.url || url;

        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
            window.Alpine.initTree(document.body);
        }

        const hasErrors = focusAndScrollToFirstError();
        if (!hasErrors) {
            const parsedUrl = new URL(targetUrl, window.location.origin);
            const hashTarget = parsedUrl.hash ? document.querySelector(parsedUrl.hash) : null;
            if (hashTarget) {
                hashTarget.scrollIntoView({ behavior: 'smooth' });
            } else {
                window.scrollTo({ left: desiredScroll.x, top: desiredScroll.y, behavior: 'instant' });
            }
        }

        document.documentElement.style.minHeight = prevMinHeight;

        if (pushState) {
            window.history.pushState(
                {
                    pjax: true,
                    url: targetUrl,
                    scrollX: window.scrollX || desiredScroll.x,
                    scrollY: window.scrollY || desiredScroll.y,
                },
                '',
                targetUrl
            );
        }

        initPageEffects();

        if (!hasErrors && lenisInstance) {
            const finalY = window.scrollY || document.documentElement.scrollTop || 0;
            lenisInstance.resize();
            lenisInstance.scrollTo(finalY, { immediate: true, force: true });
            requestAnimationFrame(() => {
                if (lenisInstance) {
                    lenisInstance.resize();
                    lenisInstance.scrollTo(window.scrollY || document.documentElement.scrollTop || 0, {
                        immediate: true,
                        force: true,
                    });
                }
            });
        }

        setLoaderProgress(100, true);
        setTimeout(() => setLoaderProgress(0, false), 220);
    } catch (err) {
        console.error('PJAX navigation error:', err);
        setLoaderProgress(0, false);
        showPjaxError('Gagal memuat halaman. Silakan coba lagi.');
    } finally {
        isNavigating = false;
    }
}

function shouldHandleLink(anchor, event) {
    if (!anchor) return false;
    if (event.defaultPrevented) return false;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return false;
    if (anchor.hasAttribute('download') || anchor.dataset.noPjax !== undefined) return false;
    if (anchor.target && anchor.target !== '_self') return false;

    const href = anchor.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) {
        return false;
    }

    const parsed = new URL(anchor.href, window.location.origin);
    if (parsed.origin !== window.location.origin) return false;
    if (parsed.pathname.endsWith('/unduh') || parsed.pathname.endsWith('/pratinjau') || parsed.pathname === '/sitemap.xml') return false;

    // Same-page hash navigation
    if (parsed.pathname === window.location.pathname && parsed.search === window.location.search && parsed.hash) {
        return false;
    }

    return true;
}

function initPjaxNavigation() {
    if (pjaxInitialized) return;
    pjaxInitialized = true;

    if ('scrollRestoration' in window.history) {
        window.history.scrollRestoration = 'manual';
    }

    window.history.replaceState(
        {
            pjax: true,
            url: window.location.href,
            scrollX: window.scrollX,
            scrollY: window.scrollY,
        },
        '',
        window.location.href
    );

    let scrollSaveTimer = null;
    window.addEventListener(
        'scroll',
        () => {
            if (isNavigating) return;
            clearTimeout(scrollSaveTimer);
            scrollSaveTimer = setTimeout(() => {
                if (isNavigating) return;
                window.history.replaceState(
                    {
                        ...(window.history.state || {}),
                        pjax: true,
                        url: window.location.href,
                        scrollX: window.scrollX,
                        scrollY: window.scrollY,
                    },
                    '',
                    window.location.href
                );
            }, 120);
        },
        { passive: true }
    );

    document.addEventListener('click', (event) => {
        const anchor = event.target.closest('a');
        if (!shouldHandleLink(anchor, event)) return;

        event.preventDefault();
        navigatePjax(anchor.href, { pushState: true });
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!form || form.dataset.noPjax !== undefined) return;
        if (form.target && form.target !== '_self') return;

        const action = form.getAttribute('action') || window.location.href;
        const parsedAction = new URL(action, window.location.origin);
        if (parsedAction.origin !== window.location.origin) return;

        // Logout form does a clean full redirect to reset CSRF/session state reliably
        if (parsedAction.pathname === '/keluar') return;

        event.preventDefault();

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        const formData = new FormData(form);

        // Include clicked submit button name/value (e.g. submit_action=draft|submit)
        if (event.submitter && event.submitter.name) {
            formData.set(event.submitter.name, event.submitter.value);
        }

        if (method === 'GET') {
            const params = new URLSearchParams(formData).toString();
            const targetUrl = params ? `${parsedAction.pathname}?${params}` : parsedAction.pathname;
            navigatePjax(targetUrl, { pushState: true, method: 'GET' });
        } else {
            navigatePjax(parsedAction.href, { pushState: true, method: 'POST', body: formData });
        }
    });

    window.addEventListener('popstate', (event) => {
        const targetUrl = event.state?.url || window.location.href;
        const restoreScroll =
            typeof event.state?.scrollY === 'number'
                ? { x: event.state.scrollX ?? 0, y: event.state.scrollY }
                : null;
        navigatePjax(targetUrl, { pushState: false, restoreScroll });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    ensureLoaderBar();
    Alpine.start();
    initPageEffects();
    initPjaxNavigation();
    focusAndScrollToFirstError();
});

window.refreshLucideIcons = initLucideIcons;
