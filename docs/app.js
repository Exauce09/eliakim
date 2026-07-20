(function () {
    const app = document.getElementById('app');
    const header = document.getElementById('header');
    const menuBtn = document.getElementById('menuBtn');
    const mobileNav = document.getElementById('mobileNav');
    const data = window.ELIAKIM_DEMO;
    let slideIndex = 0;
    let slideTimer = null;
    let filters = { search: '', department: '', location: '' };

    menuBtn.addEventListener('click', () => mobileNav.classList.toggle('open'));
    mobileNav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => mobileNav.classList.remove('open')));

    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    function parseRoute() {
        const hash = location.hash.replace(/^#\/?/, '') || '';
        const parts = hash.split('/').filter(Boolean);
        if (parts[0] === 'offre' && parts[1]) return { name: 'job', id: Number(parts[1]) };
        if (parts[0] === 'postuler' && parts[1]) return { name: 'apply', id: Number(parts[1]) };
        if (parts[0] === 'merci' && parts[1]) return { name: 'thanks', id: Number(parts[1]) };
        return { name: 'home' };
    }

    function findJob(id) {
        return data.jobs.find((j) => j.id === id);
    }

    function setHeaderMode(mode) {
        header.classList.toggle('on-dark', mode === 'dark');
        header.classList.toggle('solid', mode === 'solid');
        if (mode !== 'dark') header.classList.add('scrolled');
        else if (window.scrollY <= 40) header.classList.remove('scrolled');
    }

    function filteredJobs() {
        return data.jobs.filter((job) => {
            const q = filters.search.trim().toLowerCase();
            const matchQ = !q || [job.title, job.description, job.department, job.location].join(' ').toLowerCase().includes(q);
            const matchD = !filters.department || job.department === filters.department;
            const matchL = !filters.location || job.location === filters.location;
            return matchQ && matchD && matchL;
        });
    }

    function departments() {
        return [...new Set(data.jobs.map((j) => j.department))].sort();
    }

    function locations() {
        return [...new Set(data.jobs.map((j) => j.location))].sort();
    }

    function renderHome() {
        setHeaderMode('dark');
        const jobs = filteredJobs();
        const depts = departments();
        const locs = locations();

        app.innerHTML = `
            <section class="hero">
                ${data.heroSlides.map((s, i) => `
                    <div class="hero-slide ${i === slideIndex ? 'active' : ''}" data-slide="${i}">
                        <img src="${s.image}" alt="${s.tag}">
                        <div class="hero-overlay"></div>
                    </div>
                `).join('')}
                <div class="hero-blob a"></div>
                <div class="hero-blob b"></div>
                <div class="hero-content">
                    <div class="fade-up">
                        <div class="badge-live">
                            <span class="ping"><span></span></span>
                            ${data.jobs.length} postes disponibles
                        </div>
                        <h1>Construisez votre <span>avenir professionnel</span></h1>
                        <p class="hero-lead">Découvrez nos opportunités, notre culture et un processus de recrutement pensé pour vous.</p>
                        <div class="hero-actions">
                            <a class="btn-primary" href="#offres">Voir les offres →</a>
                            <a class="btn-ghost" href="#entreprise">Notre entreprise</a>
                        </div>
                        <div class="hero-dots" id="heroDots">
                            ${data.heroSlides.map((s, i) => `<button class="${i === slideIndex ? 'active' : ''}" data-dot="${i}" aria-label="Slide ${i + 1}"></button>`).join('')}
                            <span id="heroTag">${data.heroSlides[slideIndex].tag}</span>
                        </div>
                    </div>
                    <div class="stats-grid fade-up">
                        <div class="stat-card"><strong data-count="${data.jobs.length}">0</strong><p>Offres actives</p></div>
                        <div class="stat-card"><strong data-count="${depts.length}">0</strong><p>Départements</p></div>
                        <div class="stat-wide">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=100&q=80" alt="RH">
                            <div>
                                <strong style="font-size:1rem">Réponse sous 15 jours</strong>
                                <p style="margin:0;color:#c7d2fe;font-size:.875rem">Engagement transparence à chaque étape</p>
                            </div>
                        </div>
                    </div>
                </div>
                <a class="scroll-hint" href="#offres"><span>Défiler</span>↓</a>
            </section>

            <div class="ticker">
                <div class="ticker-track">
                    ${[...data.jobs, ...data.jobs].map((j) => `<span>${j.title} · ${j.location}</span>`).join('')}
                </div>
            </div>

            <section id="offres" class="section">
                <div class="section-inner">
                    <div class="section-center">
                        <span class="eyebrow">Opportunités</span>
                        <h2>Offres d'emploi</h2>
                        <p class="lead">Trouvez le poste qui vous correspond</p>
                    </div>
                    <div class="filters">
                        <input id="filterSearch" type="search" placeholder="Rechercher un poste..." value="${filters.search}">
                        <select id="filterDept">
                            <option value="">Tous les départements</option>
                            ${depts.map((d) => `<option value="${d}" ${filters.department === d ? 'selected' : ''}>${d}</option>`).join('')}
                        </select>
                        <select id="filterLoc">
                            <option value="">Tous les lieux</option>
                            ${locs.map((l) => `<option value="${l}" ${filters.location === l ? 'selected' : ''}>${l}</option>`).join('')}
                        </select>
                    </div>
                    <div class="jobs-grid" id="jobsGrid">
                        ${jobs.length ? jobs.map((job) => `
                            <article class="job-card">
                                <div class="job-media">
                                    <img src="${window.deptImage(job.department)}" alt="${job.title}">
                                    <span class="job-open">Ouverte</span>
                                    <h3>${job.title}</h3>
                                </div>
                                <div class="job-body">
                                    <div class="chips">
                                        <span class="chip">${job.department}</span>
                                        <span class="chip">${job.location}</span>
                                    </div>
                                    <p>${job.description}</p>
                                    <div class="job-foot">
                                        <span style="font-size:.75rem;color:#94a3b8">Demo ELIAKIM</span>
                                        <a href="#/offre/${job.id}">Détails →</a>
                                    </div>
                                </div>
                            </article>
                        `).join('') : '<p style="text-align:center;padding:3rem;color:#64748b">Aucune offre trouvée</p>'}
                    </div>
                </div>
            </section>

            <section id="entreprise" class="section" style="background:#fff">
                <div class="section-inner two-col">
                    <div>
                        <span class="eyebrow" style="background:transparent;padding:0">Qui sommes-nous</span>
                        <h2>Une équipe engagée pour vos talents</h2>
                        <p class="lead" style="margin-top:1rem">ELIAKIM accompagne les entreprises dans le recrutement de profils qualifiés avec transparence et professionnalisme.</p>
                        <div class="value-row"><div class="value-icon" style="background:linear-gradient(135deg,#3b82f6,#2563eb)">👁</div><div><strong>Transparence</strong><p style="color:#64748b;font-size:.875rem">Un processus clair à chaque étape.</p></div></div>
                        <div class="value-row"><div class="value-icon" style="background:linear-gradient(135deg,#10b981,#059669)">⚡</div><div><strong>Réactivité</strong><p style="color:#64748b;font-size:.875rem">Réponse sous 15 jours garantie.</p></div></div>
                        <div class="value-row"><div class="value-icon" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed)">⚖</div><div><strong>Équité</strong><p style="color:#64748b;font-size:.875rem">Chaque candidature traitée équitablement.</p></div></div>
                    </div>
                    <div class="gallery">
                        <div>
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&q=80" alt="Entretien" style="height:12rem;margin-bottom:.75rem">
                            <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=600&q=80" alt="Équipe" style="height:8rem">
                        </div>
                        <div style="padding-top:2rem">
                            <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?w=600&q=80" alt="Bureau" style="height:8rem;margin-bottom:.75rem">
                            <div class="gallery-card"><strong>${data.jobs.length}+</strong><span style="opacity:.85;font-size:.875rem">Postes ouverts actuellement</span></div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="processus" class="section process">
                <div class="section-inner">
                    <div class="section-center">
                        <span class="eyebrow" style="background:transparent;color:#818cf8;padding:0">Comment ça marche</span>
                        <h2>Notre processus</h2>
                    </div>
                    <div class="process-grid">
                        <div class="process-card"><span class="process-num">01</span><h3>Candidature reçue</h3><p>Votre dossier est enregistré et étudié par notre équipe RH.</p></div>
                        <div class="process-card"><span class="process-num">02</span><h3>Présélection</h3><p>Analyse du profil et des compétences par rapport au poste.</p></div>
                        <div class="process-card"><span class="process-num">03</span><h3>Entretien</h3><p>Échange avec le recruteur et le manager concerné.</p></div>
                        <div class="process-card"><span class="process-num">04</span><h3>Décision</h3><p>Proposition d'embauche ou retour constructif sous 15 jours.</p></div>
                    </div>
                </div>
            </section>

            <section class="section" style="background:linear-gradient(#fff,#f8fafc)">
                <div class="section-inner">
                    <div class="section-center">
                        <span class="eyebrow">Témoignages</span>
                        <h2>Ils nous font confiance</h2>
                    </div>
                    <div class="testimonials">
                        ${data.testimonials.map((t) => `
                            <div class="t-card">
                                <p>« ${t.quote} »</p>
                                <strong>${t.name}</strong>
                                <span>${t.role}</span>
                            </div>
                        `).join('')}
                    </div>
                </div>
            </section>

            <section class="section" style="background:#fff">
                <div class="section-inner">
                    <div class="section-center">
                        <span class="eyebrow">FAQ</span>
                        <h2>Questions fréquentes</h2>
                    </div>
                    <div class="faq-list">
                        <div class="faq-item">
                            <button type="button">Comment postuler à une offre ? <span>▾</span></button>
                            <div class="answer">Consultez le détail de l'offre et cliquez sur « Postuler en ligne » pour remplir le formulaire et joindre votre CV.</div>
                        </div>
                        <div class="faq-item">
                            <button type="button">Quel est le délai de réponse ? <span>▾</span></button>
                            <div class="answer">Nous nous engageons à vous répondre sous 15 jours après chaque étape clé du processus de recrutement.</div>
                        </div>
                        <div class="faq-item">
                            <button type="button">Puis-je postuler à plusieurs offres ? <span>▾</span></button>
                            <div class="answer">Oui, vous pouvez candidater à plusieurs postes. Chaque candidature est étudiée individuellement.</div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="cta-box section-inner" style="margin-bottom:4rem">
                <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1200&q=80" alt="Équipe">
                <div class="overlay"></div>
                <div class="cta-inner">
                    <div>
                        <p style="color:#a5b4fc;font-weight:600;font-size:.875rem">Démo en ligne</p>
                        <h2 style="margin:0;font-size:1.5rem">Explorez le site public ELIAKIM</h2>
                        <p style="margin-top:.5rem;color:#cbd5e1">Offres, détails et formulaire de candidature (simulation).</p>
                    </div>
                    <a class="btn-primary" href="#offres">Voir les offres</a>
                </div>
            </div>
        `;

        bindHomeEvents();
        startCarousel();
        animateCounters();
    }

    function bindHomeEvents() {
        document.getElementById('filterSearch')?.addEventListener('input', (e) => {
            filters.search = e.target.value;
            renderHome();
            document.getElementById('filterSearch')?.focus();
            const el = document.getElementById('filterSearch');
            if (el) el.setSelectionRange(el.value.length, el.value.length);
        });
        document.getElementById('filterDept')?.addEventListener('change', (e) => {
            filters.department = e.target.value;
            renderHome();
        });
        document.getElementById('filterLoc')?.addEventListener('change', (e) => {
            filters.location = e.target.value;
            renderHome();
        });
        document.querySelectorAll('[data-dot]').forEach((btn) => {
            btn.addEventListener('click', () => {
                slideIndex = Number(btn.dataset.dot);
                updateSlides();
            });
        });
        document.querySelectorAll('.faq-item button').forEach((btn) => {
            btn.addEventListener('click', () => btn.parentElement.classList.toggle('open'));
        });
    }

    function updateSlides() {
        document.querySelectorAll('.hero-slide').forEach((el, i) => el.classList.toggle('active', i === slideIndex));
        document.querySelectorAll('[data-dot]').forEach((el, i) => el.classList.toggle('active', i === slideIndex));
        const tag = document.getElementById('heroTag');
        if (tag) tag.textContent = data.heroSlides[slideIndex].tag;
    }

    function startCarousel() {
        clearInterval(slideTimer);
        slideTimer = setInterval(() => {
            slideIndex = (slideIndex + 1) % data.heroSlides.length;
            updateSlides();
        }, 5000);
    }

    function animateCounters() {
        document.querySelectorAll('[data-count]').forEach((el) => {
            const target = Number(el.dataset.count);
            const start = performance.now();
            const tick = (now) => {
                const p = Math.min((now - start) / 1200, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });
    }

    function renderJob(id) {
        clearInterval(slideTimer);
        const job = findJob(id);
        if (!job) return renderHome();
        setHeaderMode('solid');
        window.scrollTo(0, 0);

        app.innerHTML = `
            <section class="page-hero">
                <div class="page-hero-inner">
                    <a class="back-link" href="#/">← Retour aux offres</a>
                    <span class="job-open" style="position:static;display:inline-block;margin-top:1.5rem">Offre ouverte</span>
                    <h1>${job.title}</h1>
                    <div class="chips" style="margin-top:1rem">
                        <span class="chip" style="background:rgba(255,255,255,.12);color:#fff">${job.department}</span>
                        <span class="chip" style="background:rgba(255,255,255,.12);color:#fff">${job.location}</span>
                    </div>
                </div>
            </section>
            <div class="page-wrap">
                <div class="panel" style="margin-bottom:1.25rem">
                    <h2>Description du poste</h2>
                    <p class="desc">${job.description}</p>
                </div>
                <div class="panel">
                    <h2>Intéressé(e) ?</h2>
                    <p class="muted">Postulez en ligne en quelques minutes. Joignez votre CV au format PDF, DOC ou DOCX.</p>
                    <a class="btn-submit" style="display:inline-flex;justify-content:center;width:auto;padding:0.9rem 1.5rem" href="#/postuler/${job.id}">Postuler en ligne</a>
                </div>
            </div>
        `;
    }

    function renderApply(id) {
        clearInterval(slideTimer);
        const job = findJob(id);
        if (!job) return renderHome();
        setHeaderMode('solid');
        window.scrollTo(0, 0);

        app.innerHTML = `
            <section class="page-hero">
                <div class="page-hero-inner">
                    <a class="back-link" href="#/offre/${job.id}">← Retour à l'offre</a>
                    <h1>Postuler</h1>
                    <p style="margin-top:.75rem;color:#cbd5e1;font-size:1.1rem">${job.title}</p>
                </div>
            </section>
            <div class="page-wrap">
                <div class="panel">
                    <h2>Votre candidature</h2>
                    <p class="muted">Remplissez le formulaire. Notre équipe RH vous répondra sous 15 jours.</p>
                    <form id="applyForm" class="form-grid">
                        <div class="form-row">
                            <div>
                                <label for="first_name">Prénom *</label>
                                <input id="first_name" name="first_name" required>
                            </div>
                            <div>
                                <label for="last_name">Nom *</label>
                                <input id="last_name" name="last_name" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div>
                                <label for="email">Email *</label>
                                <input id="email" name="email" type="email" required>
                            </div>
                            <div>
                                <label for="phone">Téléphone</label>
                                <input id="phone" name="phone" type="tel">
                            </div>
                        </div>
                        <div>
                            <label for="skills">Compétences & message</label>
                            <textarea id="skills" name="skills" rows="4" placeholder="Décrivez brièvement votre profil..."></textarea>
                        </div>
                        <div>
                            <label>CV * <span style="font-weight:400;color:#94a3b8">(PDF, DOC, DOCX)</span></label>
                            <div class="dropzone" id="dropzone">Glissez votre CV ici ou cliquez pour parcourir</div>
                            <input type="file" id="cv" accept=".pdf,.doc,.docx" hidden required>
                        </div>
                        <p class="note-demo">Démo GitHub Pages : la candidature n'est pas enregistrée côté serveur. En local avec Laravel, elle apparaît dans l'espace RH.</p>
                        <button class="btn-submit" type="submit">Postuler — ${job.title}</button>
                    </form>
                </div>
            </div>
        `;

        const drop = document.getElementById('dropzone');
        const fileInput = document.getElementById('cv');
        drop.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', () => {
            drop.textContent = fileInput.files[0] ? fileInput.files[0].name : 'Glissez votre CV ici ou cliquez pour parcourir';
        });
        document.getElementById('applyForm').addEventListener('submit', (e) => {
            e.preventDefault();
            if (!fileInput.files[0]) {
                alert('Veuillez joindre un CV.');
                return;
            }
            location.hash = `#/merci/${job.id}`;
        });
    }

    function renderThanks(id) {
        clearInterval(slideTimer);
        const job = findJob(id);
        if (!job) return renderHome();
        setHeaderMode('solid');
        window.scrollTo(0, 0);

        app.innerHTML = `
            <div class="page-wrap" style="padding-top:8rem">
                <div class="panel success-box">
                    <div class="success-icon">✓</div>
                    <h1 style="margin-top:1.5rem;font-size:1.75rem">Candidature envoyée !</h1>
                    <p style="margin-top:1rem;color:#475569">Merci pour votre candidature au poste de <strong>${job.title}</strong>.</p>
                    <p class="note-demo">Ceci est une simulation sur GitHub Pages. Pour la démo complète (dashboard RH, pipeline, CV stockés), lancez le projet en local.</p>
                    <div style="margin-top:2rem;display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap">
                        <a class="btn-primary" href="#/">Voir les autres offres</a>
                        <a class="btn-ghost" style="color:#334155;border-color:#e2e8f0;background:#fff" href="#/offre/${job.id}">Retour à l'offre</a>
                    </div>
                </div>
            </div>
        `;
    }

    function render() {
        const route = parseRoute();
        if (route.name === 'job') renderJob(route.id);
        else if (route.name === 'apply') renderApply(route.id);
        else if (route.name === 'thanks') renderThanks(route.id);
        else renderHome();
    }

    window.addEventListener('hashchange', render);
    render();
})();
