window.ELIAKIM_DEMO = {
    jobs: [
        {
            id: 1,
            title: 'Développeur Full Stack',
            department: 'Technique',
            location: 'Paris',
            description: "Rejoignez notre équipe technique pour concevoir et maintenir nos applications web.\n\nProfil recherché :\n- 3+ ans d'expérience PHP/Laravel et Vue.js\n- Bonnes pratiques (tests, CI/CD, revue de code)\n- Esprit d'équipe et curiosité technique\n\nNous offrons : télétravail partiel, mutuelle, budget formation.",
        },
        {
            id: 2,
            title: 'Chargé(e) de recrutement',
            department: 'Ressources Humaines',
            location: 'Lyon',
            description: "Vous accompagnez les managers dans leurs recrutements de A à Z : sourcing, entretiens, suivi candidats.\n\nCompétences clés : conduite d'entretien, outils ATS, sens du relationnel, rigueur administrative.",
        },
        {
            id: 3,
            title: 'Designer UX/UI',
            department: 'Design',
            location: 'Paris',
            description: "Créez des interfaces intuitives pour nos produits RH et nos sites carrière.\n\nStack : Figma, design system, prototypage, tests utilisateurs.\nVous collaborez étroitement avec l'équipe produit et développement.",
        },
        {
            id: 4,
            title: 'Chef de projet digital',
            department: 'Technique',
            location: 'Lyon',
            description: "Pilotez les projets digitaux de l'entreprise (refonte site, outils internes, intégrations).\n\nExpérience en gestion de projet agile, coordination multi-équipes, reporting direction.",
        },
        {
            id: 5,
            title: 'Data Analyst',
            department: 'Data',
            location: 'Paris',
            description: "Analysez nos données recrutement et RH pour aider à la prise de décision.\n\nSQL, Python, visualisation (Chart.js, Power BI), reporting mensuel aux équipes direction.",
        },
        {
            id: 6,
            title: 'Responsable marketing',
            department: 'Marketing',
            location: 'Paris',
            description: "Définissez et déployez la stratégie marketing de la marque employeur ELIAKIM.\n\nSEO, réseaux sociaux, campagnes d'acquisition candidats, partenariats écoles.",
        },
        {
            id: 7,
            title: 'Stagiaire développement web',
            department: 'Technique',
            location: 'Lyon',
            description: "Stage de 6 mois au sein de l'équipe technique.\n\nVous participerez au développement de fonctionnalités sur notre plateforme Laravel/Vue sous la supervision d'un mentor.",
        },
    ],
    heroSlides: [
        { image: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1400&q=80', tag: 'Collaboration' },
        { image: 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1400&q=80', tag: 'Innovation' },
        { image: 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=1400&q=80', tag: 'Croissance' },
    ],
    testimonials: [
        { quote: "Processus clair et réactif. J'ai eu un retour sous 10 jours après mon entretien.", name: 'Sophie Martin', role: 'Développeuse Full Stack' },
        { quote: "Une équipe RH à l'écoute qui valorise chaque profil avec professionnalisme.", name: 'Karim Benali', role: 'Chargé de recrutement' },
        { quote: "Expérience candidat fluide : transparence, respect des délais, communication excellente.", name: 'Claire Dubois', role: 'Designer UX' },
    ],
};

window.deptImage = function (dept) {
    const map = {
        Technique: 'https://images.unsplash.com/photo-1517694712202-14dd9538a43f?w=800&q=80',
        'Ressources Humaines': 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=800&q=80',
        Design: 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800&q=80',
        Data: 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80',
        Marketing: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&q=80',
    };
    return map[dept] || 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?w=800&q=80';
};
