const travelTools = document.querySelector('[data-travel-tools]');
if (travelTools) {
    const tabs = [...travelTools.querySelectorAll('[role="tab"]')];
    const activate = (selected) => {
        for (const tab of tabs) {
            const active = tab === selected;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
        }
    };
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activate(tab));
        tab.addEventListener('keydown', (event) => {
            const direction = getComputedStyle(tab).direction === 'rtl' ? -1 : 1;
            const target = {
                Home: tabs[0],
                End: tabs.at(-1),
                ArrowRight: tabs[(index + direction + tabs.length) % tabs.length],
                ArrowLeft: tabs[(index - direction + tabs.length) % tabs.length],
            }[event.key];
            if (!(target instanceof HTMLElement)) return;
            event.preventDefault();
            activate(target);
            target.focus();
        });
    });

    const statusForm = travelTools.querySelector('[data-flight-status]');
    const mode = statusForm.elements.status_mode;
    const updateStatusFields = () => {
        for (const group of statusForm.querySelectorAll('[data-status-fields]')) {
            const active = group.dataset.statusFields === mode.value;
            group.hidden = !active;
            for (const field of group.querySelectorAll('input, select')) {
                field.disabled = !active;
                field.required = active;
            }
        }
    };
    mode.addEventListener('change', updateStatusFields);
    updateStatusFields();
}

const form = document.querySelector('.landing-search');

if (form) {
    const { from, to, depart, return: returnDate, trip } = form.elements;
    const travelers = ['adults', 'youth', 'children', 'infants'].map((name) => form.elements[name]);
    const today = new Date();
    today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
    depart.min ||= today.toISOString().slice(0, 10);
    const single = form.querySelector('[data-single-trip]');
    const multi = form.querySelector('[data-multi-trip]');
    const legs = [...multi.querySelectorAll('[data-trip-leg]')];
    const addLeg = multi.querySelector('[data-add-leg]');
    const removeLeg = multi.querySelector('[data-remove-leg]');
    let legCount = 2;

    const updateSearch = () => {
        const roundTrip = trip.value === 'round-trip';
        const multiCity = trip.value === 'multi-city';
        single.hidden = single.disabled = multiCity;
        multi.hidden = multi.disabled = !multiCity;
        addLeg.hidden = legCount === legs.length;
        removeLeg.hidden = legCount === 2;
        let earliest = depart.min;
        legs.forEach((leg, index) => {
            leg.hidden = leg.disabled = index >= legCount;
            if (leg.disabled) return;
            const [origin, destination, date] = leg.elements;
            destination.setCustomValidity(origin.value && origin.value === destination.value ? form.dataset.swapError : '');
            date.min = earliest;
            if (date.value > earliest) earliest = date.value;
        });
        returnDate.closest('.return-date').hidden = !roundTrip;
        returnDate.disabled = !roundTrip;
        returnDate.required = roundTrip;
        returnDate.min = depart.value > depart.min ? depart.value : depart.min;
        to.setCustomValidity(from.value && from.value === to.value ? form.dataset.swapError : '');
        const count = travelers.reduce((total, field) => total + Number(field.value), 0);
        for (const field of travelers) {
            const stepper = field.closest('[data-traveler-counter]');
            stepper.querySelector('[data-step="-1"]').disabled = field.value === field.min;
            stepper.querySelector('[data-step="1"]').disabled = field.value === field.max || count >= 9;
        }
        form.querySelector('[data-traveler-summary]').textContent = count === 1
            ? form.dataset.travelerOne
            : form.dataset.travelerMany.replace(':count', count);
    };

    form.addEventListener('change', updateSearch);
    addLeg.addEventListener('click', () => {
        legCount += 1;
        updateSearch();
        legs[legCount - 1].elements[0].focus();
    });
    removeLeg.addEventListener('click', () => {
        legCount -= 1;
        updateSearch();
        addLeg.focus();
    });
    for (const button of form.querySelectorAll('[data-step]')) {
        button.addEventListener('click', () => {
            const field = button.closest('[data-traveler-counter]').querySelector('input');
            field.stepUp(Number(button.dataset.step));
            updateSearch();
        });
    }
    form.querySelector('.swap-airports').addEventListener('click', () => {
        [from.value, to.value] = [to.value, from.value];
        updateSearch();
    });
    updateSearch();
}

const promptButtons = [...document.querySelectorAll('[data-prompt]')];
for (const button of promptButtons) {
    button.addEventListener('click', () => {
        document.querySelector('[data-preview-question]').textContent = button.textContent;
        document.querySelector('[data-preview-answer]').textContent = button.dataset.prompt;
        for (const prompt of promptButtons) {
            prompt.setAttribute('aria-pressed', String(prompt === button));
        }
    });
}

const cabinPreview = document.querySelector('#cabins');
if (cabinPreview) {
    const cabinOptions = cabinPreview.querySelector('.cabin-options');
    const showCabin = () => {
        const selected = cabinOptions.querySelector(':checked').value;
        for (const figure of cabinPreview.querySelectorAll('[data-cabin]')) {
            figure.hidden = figure.dataset.cabin !== selected;
        }
    };
    cabinOptions.addEventListener('change', showCabin);
    showCabin();
}

const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
const destinationCarousel = document.querySelector('[data-destination-carousel]');

if (destinationCarousel) {
    const track = destinationCarousel.querySelector('#featured-destinations');
    const controls = destinationCarousel.querySelector('[data-destination-controls]');
    const autoplay = controls.querySelector('[data-destination-autoplay]');
    const [firstSlide, secondSlide] = track.children;
    let paused = false;
    let inView = false;
    let rotation;

    const move = (direction) => {
        const step = Math.abs(secondSlide.getBoundingClientRect().left - firstSlide.getBoundingClientRect().left);
        const end = track.scrollWidth - track.clientWidth;
        const offset = Math.abs(track.scrollLeft);
        const atEdge = direction > 0 ? offset >= end - 2 : offset <= 2;
        const target = atEdge
            ? (direction > 0 ? 0 : end)
            : Math.max(0, Math.min(end, (Math.round(offset / step) + direction) * step));
        const sign = getComputedStyle(track).direction === 'rtl' ? -1 : 1;
        track.scrollTo({ left: target * sign, behavior: motion.matches || atEdge ? 'instant' : 'smooth' });
    };

    const updateRotation = () => {
        clearInterval(rotation);
        autoplay.hidden = motion.matches;
        if (!paused && !motion.matches && inView && !document.hidden) {
            rotation = setInterval(() => {
                if (!track.matches(':hover, :focus-within')) move(1);
            }, 4500);
        }
    };

    for (const [selector, direction] of [['[data-destination-previous]', -1], ['[data-destination-next]', 1]]) {
        controls.querySelector(selector).addEventListener('click', () => {
            move(direction);
            updateRotation();
        });
    }
    autoplay.addEventListener('click', () => {
        paused = !paused;
        autoplay.textContent = paused ? autoplay.dataset.resumeLabel : autoplay.dataset.pauseLabel;
        updateRotation();
    });
    const observer = new IntersectionObserver(([entry]) => {
        inView = entry.isIntersecting;
        updateRotation();
    }, { threshold: .25 });
    observer.observe(track);
    document.addEventListener('visibilitychange', updateRotation);
    motion.addEventListener('change', updateRotation);
    controls.hidden = false;
}

const heroVideo = document.querySelector('[data-hero-video]');

if (heroVideo) {
    const toggle = document.querySelector('[data-hero-video-toggle]');
    let userPaused = false;

    const play = () => {
        if (!heroVideo.hasAttribute('src')) heroVideo.src = heroVideo.dataset.heroVideo;
        return heroVideo.play().catch(() => {});
    };

    const updatePlayback = () => {
        if (motion.matches) {
            heroVideo.pause();
            heroVideo.hidden = true;
            toggle.hidden = true;
        } else if (!userPaused) {
            play();
        } else if (heroVideo.readyState >= 2) {
            heroVideo.hidden = false;
            toggle.hidden = false;
        }
    };

    heroVideo.addEventListener('playing', () => {
        if (motion.matches) return;
        heroVideo.hidden = false;
        toggle.hidden = false;
        toggle.textContent = toggle.dataset.pauseLabel;
    });
    heroVideo.addEventListener('pause', () => {
        toggle.textContent = toggle.dataset.playLabel;
    });
    heroVideo.addEventListener('error', () => {
        heroVideo.hidden = true;
        toggle.hidden = true;
    });
    toggle.addEventListener('click', () => {
        userPaused = !heroVideo.paused;
        if (userPaused) heroVideo.pause();
        else play();
    });
    motion.addEventListener('change', updatePlayback);
    updatePlayback();
}

const journey = document.querySelector('.landing-journey');
if (journey && !motion.matches) {
    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('reveal-in');
                observer.unobserve(entry.target);
            }
        }
    }, { threshold: .12 });
    document.querySelectorAll('[data-reveal]').forEach((section) => observer.observe(section));

    let frame;
    const updatePath = () => {
        const { top, height } = journey.getBoundingClientRect();
        const progress = Math.max(0, Math.min(1, (innerHeight * .8 - top) / height));
        journey.style.setProperty('--path-offset', 1 - progress);
        frame = undefined;
    };
    const schedule = () => { frame ??= requestAnimationFrame(updatePath); };
    addEventListener('scroll', schedule, { passive: true });
    addEventListener('resize', schedule);
    updatePath();
}

for (const photo of document.querySelectorAll('[data-destination-photo]')) {
    const showTextCard = () => {
        photo.hidden = true;
        photo.closest('.destination-card').classList.add('destination-card-text');
    };
    photo.addEventListener('error', showTextCard, { once: true });
    if (photo.complete && !photo.naturalWidth) showTextCard();
}

for (const photo of document.querySelectorAll('[data-directory-photo]')) {
    const showFallback = () => { photo.hidden = true; };
    photo.addEventListener('error', showFallback, { once: true });
    if (photo.complete && !photo.naturalWidth) showFallback();
}
