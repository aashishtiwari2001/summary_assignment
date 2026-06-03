<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gemini Note Summarizer & Semantic Search</title>

    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    <style>
        :root {
            --bg-color: #0b0f19;
            --card-bg: #151d30;
            --card-border: rgba(255, 255, 255, 0.06);
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --accent: #10b981;
            --accent-hover: #059669;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --danger: #ef4444;
            --font-display: 'Outfit', sans-serif;
            --font-sans: 'Inter', sans-serif;
            --shadow-premium: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.3);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            font-family: var(--font-sans);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* App Shell */
        .app-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--card-border);
            padding-bottom: 1.5rem;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-family: var(--font-display);
            font-size: 1.25rem;
            color: #fff;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.4);
        }

        .logo-text h1 {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(to right, #ffffff, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-text p {
            font-size: 0.75rem;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            font-family: var(--font-sans);
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            text-decoration: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .btn-accent {
            background-color: var(--accent);
            color: white;
        }

        .btn-accent:hover {
            background-color: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--card-border);
            color: var(--text-main);
        }

        .btn-outline:hover {
            background-color: rgba(255, 255, 255, 0.03);
            border-color: var(--text-muted);
        }

        .btn-danger {
            background-color: transparent;
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-danger:hover {
            background-color: rgba(239, 68, 68, 0.1);
            border-color: var(--danger);
        }

        .btn-small {
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
            border-radius: 0.375rem;
        }

        /* Glass Cards */
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 1rem;
            padding: 1.75rem;
            box-shadow: var(--shadow-premium);
            transition: var(--transition);
        }

        /* Login Wrapper */
        .login-wrapper {
            max-width: 420px;
            margin: 4rem auto;
            width: 100%;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h2 {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-muted);
        }

        .form-control {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--card-border);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: var(--text-main);
            font-family: var(--font-sans);
            font-size: 0.875rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        .alert {
            background-color: rgba(239, 68, 68, 0.15);
            border: 1px solid var(--danger);
            color: #fca5a5;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
            display: none;
        }

        /* Search Section */
        .search-section {
            display: flex;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .search-wrapper {
            flex-grow: 1;
            position: relative;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        .search-control {
            padding-left: 2.75rem;
            font-size: 1rem;
        }

        /* Main Workspace Layout */
        .workspace {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 2rem;
        }

        @media (max-width: 900px) {
            .workspace {
                grid-template-columns: 1fr;
            }
        }

        .sticky-column {
            position: sticky;
            top: 2rem;
            height: fit-content;
        }

        .workspace-title {
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Notes Feed */
        .notes-feed {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .note-card {
            border: 1px solid var(--card-border);
            border-radius: 1rem;
            background-color: var(--card-bg);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            animation: slideUp 0.4s ease-out forwards;
        }

        .note-card:hover {
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .note-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }

        .note-title {
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .similarity-badge {
            background-color: rgba(16, 185, 129, 0.15);
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: var(--font-sans);
        }

        .note-content {
            font-size: 0.875rem;
            line-height: 1.6;
            color: var(--text-muted);
            white-space: pre-wrap;
        }

        /* AI Summary Container */
        .summary-container {
            background-color: rgba(99, 102, 241, 0.04);
            border: 1px dashed rgba(99, 102, 241, 0.2);
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            font-size: 0.875rem;
            color: #c7d2fe;
            position: relative;
            overflow: hidden;
        }

        .summary-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            font-size: 0.8rem;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .summary-text {
            line-height: 1.5;
        }

        .summary-text ul {
            list-style-type: none;
        }

        .summary-text li {
            position: relative;
            padding-left: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .summary-text li:last-child {
            margin-bottom: 0;
        }

        .summary-text li::before {
            content: "✦";
            position: absolute;
            left: 0;
            color: var(--primary);
        }

        /* Loading shimmer animation */
        .shimmer-wrapper {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .shimmer-line {
            height: 0.75rem;
            background: linear-gradient(to right, rgba(99, 102, 241, 0.1) 8%, rgba(99, 102, 241, 0.2) 18%, rgba(99, 102, 241, 0.1) 33%);
            background-size: 800px 104px;
            animation: waveLines 1.2s infinite linear;
            border-radius: 4px;
        }

        .shimmer-line:nth-child(2) {
            width: 85%;
        }

        .shimmer-line:nth-child(3) {
            width: 70%;
        }

        @keyframes waveLines {
            0% {
                background-position: -468px 0;
            }
            100% {
                background-position: 468px 0;
            }
        }

        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
            border: 2px dashed var(--card-border);
            border-radius: 1rem;
        }

        .empty-state svg {
            margin: 0 auto 1.5rem;
            color: var(--text-muted);
            opacity: 0.5;
        }

        .empty-state h3 {
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        /* Micro-interactions & animations */
        .fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .spin {
            animation: spin-anim 1s linear infinite;
        }

        @keyframes spin-anim {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="app-container">
    <!-- Header -->
    <header>
        <div class="logo-container">
            <div class="logo-icon">G</div>
            <div class="logo-text">
                <h1>Summary AI</h1>
                <p>Gemini & Semantic Search</p>
            </div>
        </div>
        <div class="user-menu" id="authMenu" style="display: none;">
            <span id="userName" style="font-size: 0.875rem; color: var(--text-muted);"></span>
            <button class="btn btn-outline btn-small" id="logoutBtn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Logout
            </button>
        </div>
    </header>

    <!-- MAIN APP SCREEN (HIDDEN BY DEFAULT) -->
    <div id="mainApp" style="display: none;" class="fade-in">
        <!-- Search Area -->
        <div class="search-section">
            <div class="search-wrapper">
                <span class="search-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <input type="text" id="searchInput" class="form-control search-control" placeholder="Search notes semantically using AI embeddings... (e.g. 'deep learning benefits')">
            </div>
            <button class="btn btn-primary" id="searchBtn">
                Search
            </button>
            <button class="btn btn-outline" id="clearSearchBtn" style="display: none;">
                Clear
            </button>
        </div>

        <div style="margin-bottom: 1.5rem; display: none;" id="searchStatus">
            <span style="font-size: 0.875rem; color: var(--accent);">Showing semantic search results sorted by similarity score.</span>
        </div>

        <!-- Main Workspace -->
        <div class="workspace">
            <!-- Left Column (Add Note) -->
            <div class="sticky-column">
                <div class="card">
                    <h2 class="workspace-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        Create New Note
                    </h2>
                    <form id="createNoteForm">
                        <div class="form-group">
                            <label for="noteTitle">Title</label>
                            <input type="text" id="noteTitle" class="form-control" placeholder="Enter note title..." required>
                        </div>
                        <div class="form-group">
                            <label for="noteContent">Content</label>
                            <textarea id="noteContent" class="form-control" rows="8" placeholder="Type or paste your note content here... Gemini will create vector embeddings automatically." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-accent" style="width: 100%; margin-top: 0.5rem;" id="submitNoteBtn">
                            Save Note
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Column (Notes List) -->
            <div>
                <h2 class="workspace-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    My Notes
                </h2>
                <div class="notes-feed" id="notesList">
                    <!-- Dynamic Notes Loaded Here -->
                </div>
            </div>
        </div>
    </div>

    <!-- LOGIN SCREEN -->
    <div id="loginScreen" class="login-wrapper fade-in">
        <div class="card">
            <div class="login-header">
                <h2>Welcome Back</h2>
                <p>Login to access your summary assignment space</p>
            </div>
            
            <div class="alert" id="loginAlert"></div>

            <form id="loginForm">
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <input type="email" id="loginEmail" class="form-control" value="test@example.com" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" class="form-control" value="12345678" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;" id="loginBtn">
                    Login
                </button>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript Integration -->
<script>
    const API_URL = '/api';
    let userToken = localStorage.getItem('token');

    // DOM Elements
    const loginScreen = document.getElementById('loginScreen');
    const mainApp = document.getElementById('mainApp');
    const authMenu = document.getElementById('authMenu');
    const userName = document.getElementById('userName');
    
    const loginForm = document.getElementById('loginForm');
    const loginEmail = document.getElementById('loginEmail');
    const loginPassword = document.getElementById('loginPassword');
    const loginAlert = document.getElementById('loginAlert');
    const loginBtn = document.getElementById('loginBtn');
    
    const notesList = document.getElementById('notesList');
    const createNoteForm = document.getElementById('createNoteForm');
    const noteTitle = document.getElementById('noteTitle');
    const noteContent = document.getElementById('noteContent');
    const submitNoteBtn = document.getElementById('submitNoteBtn');
    
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const searchStatus = document.getElementById('searchStatus');
    const logoutBtn = document.getElementById('logoutBtn');

    // App Initialization
    function init() {
        if (userToken) {
            showApp();
            fetchNotes();
        } else {
            showLogin();
        }
    }

    function showApp() {
        loginScreen.style.display = 'none';
        mainApp.style.display = 'block';
        authMenu.style.display = 'flex';
        userName.textContent = 'test@example.com';
    }

    function showLogin() {
        loginScreen.style.display = 'block';
        mainApp.style.display = 'none';
        authMenu.style.display = 'none';
    }

    // Auth Handlers
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        loginBtn.disabled = true;
        loginBtn.innerHTML = '<svg class="spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg> Logging in...';
        loginAlert.style.display = 'none';

        try {
            const response = await fetch(`${API_URL}/auth/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    email: loginEmail.value,
                    password: loginPassword.value
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                userToken = data.access_token;
                localStorage.setItem('token', userToken);
                showApp();
                fetchNotes();
            } else {
                throw new Error(data.message || 'Login failed. Please check credentials.');
            }
        } catch (error) {
            loginAlert.textContent = error.message;
            loginAlert.style.display = 'block';
        } finally {
            loginBtn.disabled = false;
            loginBtn.innerHTML = 'Login';
        }
    });

    logoutBtn.addEventListener('click', async () => {
        try {
            await fetch(`${API_URL}/auth/logout`, {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${userToken}`,
                    'Accept': 'application/json'
                }
            });
        } catch (e) {
            // Ignore error and clear local token anyway
        }
        localStorage.removeItem('token');
        userToken = null;
        showLogin();
    });

    // Handle Fetch Notes
    async function fetchNotes() {
        notesList.innerHTML = `
            <div style="text-align: center; padding: 3rem;">
                <svg class="spin" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 1rem; color: var(--primary);"><circle cx="12" cy="12" r="10"/><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                <p style="color: var(--text-muted);">Fetching your notes...</p>
            </div>
        `;

        try {
            const response = await fetch(`${API_URL}/notes`, {
                headers: {
                    'Authorization': `Bearer ${userToken}`,
                    'Accept': 'application/json'
                }
            });

            if (response.status === 401) {
                handleUnauthorized();
                return;
            }

            const data = await response.json();
            if (data.success) {
                renderNotes(data.data.data);
            }
        } catch (error) {
            notesList.innerHTML = `<div class="empty-state"><h3>Error loading notes</h3><p>${error.message}</p></div>`;
        }
    }

    // Render Note list
    function renderNotes(notes, showSimilarity = false) {
        if (!notes || notes.length === 0) {
            notesList.innerHTML = `
                <div class="empty-state">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <h3>No notes found</h3>
                    <p>Create a note to start generating embeddings and summaries.</p>
                </div>
            `;
            return;
        }

        notesList.innerHTML = '';
        notes.forEach((note) => {
            const card = document.createElement('div');
            card.className = 'note-card';
            card.id = `note-${note.id}`;

            let summaryContent = '';
            if (note.summary) {
                summaryContent = `
                    <div class="summary-container">
                        <div class="summary-header">✦ Gemini Summary</div>
                        <div class="summary-text">${formatSummary(note.summary)}</div>
                    </div>
                `;
            } else {
                summaryContent = `
                    <button class="btn btn-outline btn-small" onclick="generateSummary(${note.id})" id="summarize-btn-${note.id}">
                        ✨ Generate AI Summary
                    </button>
                    <div class="summary-container" id="summary-loader-${note.id}" style="display: none;">
                        <div class="summary-header">✦ Generating Summary...</div>
                        <div class="shimmer-wrapper">
                            <div class="shimmer-line"></div>
                            <div class="shimmer-line"></div>
                            <div class="shimmer-line"></div>
                        </div>
                    </div>
                `;
            }

            card.innerHTML = `
                <div class="note-header">
                    <div>
                        <h3 class="note-title">${escapeHTML(note.title)}</h3>
                    </div>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        ${showSimilarity ? `<span class="similarity-badge">Match</span>` : ''}
                        <button class="btn btn-danger btn-small" onclick="deleteNote(${note.id})" style="padding: 0.25rem 0.5rem;">
                            Delete
                        </button>
                    </div>
                </div>
                <div class="note-content">${escapeHTML(note.content)}</div>
                <div id="summary-section-${note.id}">
                    ${summaryContent}
                </div>
            `;
            notesList.appendChild(card);
        });
    }

    function formatSummary(summaryText) {
        if (!summaryText) return '';
        // If it already has list structure or formatting, split and output as bullets
        const lines = summaryText.split('\n').filter(line => line.trim().length > 0);
        if (lines.length > 0) {
            return `<ul>${lines.map(line => `<li>${escapeHTML(line.replace(/^-\s*/, '').replace(/^\*\s*/, ''))}</li>`).join('')}</ul>`;
        }
        return escapeHTML(summaryText);
    }

    // Create Note Form Submission
    createNoteForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        submitNoteBtn.disabled = true;
        submitNoteBtn.innerHTML = 'Saving & Embedding...';

        try {
            const response = await fetch(`${API_URL}/notes`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${userToken}`,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    title: noteTitle.value,
                    content: noteContent.value
                })
            });

            if (response.status === 401) {
                handleUnauthorized();
                return;
            }

            const data = await response.json();
            if (response.ok && data.success) {
                createNoteForm.reset();
                fetchNotes();
            } else {
                throw new Error(data.message || 'Failed to create note.');
            }
        } catch (error) {
            alert(error.message);
        } finally {
            submitNoteBtn.disabled = false;
            submitNoteBtn.innerHTML = 'Save Note';
        }
    });

    // Generate Summary
    window.generateSummary = async function(noteId) {
        const btn = document.getElementById(`summarize-btn-${noteId}`);
        const loader = document.getElementById(`summary-loader-${noteId}`);
        
        btn.style.display = 'none';
        loader.style.display = 'block';

        try {
            const response = await fetch(`${API_URL}/notes/${noteId}/summary`, {
                headers: {
                    'Authorization': `Bearer ${userToken}`,
                    'Accept': 'application/json'
                }
            });

            if (response.status === 401) {
                handleUnauthorized();
                return;
            }

            const data = await response.json();
            if (response.ok && data.success) {
                const section = document.getElementById(`summary-section-${noteId}`);
                section.innerHTML = `
                    <div class="summary-container">
                        <div class="summary-header">✦ Gemini Summary</div>
                        <div class="summary-text">${formatSummary(data.summary)}</div>
                    </div>
                `;
            } else {
                throw new Error(data.message || 'Failed to generate summary.');
            }
        } catch (error) {
            alert(error.message);
            btn.style.display = 'inline-flex';
            loader.style.display = 'none';
        }
    };

    // Semantic Vector Search
    async function performSearch() {
        const query = searchInput.value.trim();
        if (!query) {
            fetchNotes();
            clearSearchBtn.style.display = 'none';
            searchStatus.style.display = 'none';
            return;
        }

        clearSearchBtn.style.display = 'inline-flex';
        searchStatus.style.display = 'block';
        notesList.innerHTML = `
            <div style="text-align: center; padding: 3rem;">
                <svg class="spin" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 1rem; color: var(--accent);"><circle cx="12" cy="12" r="10"/><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                <p style="color: var(--text-muted);">AI Vector search calculating semantic similarity...</p>
            </div>
        `;

        try {
            const response = await fetch(`${API_URL}/notes/search/embedding?q=${encodeURIComponent(query)}`, {
                headers: {
                    'Authorization': `Bearer ${userToken}`,
                    'Accept': 'application/json'
                }
            });

            if (response.status === 401) {
                handleUnauthorized();
                return;
            }

            const data = await response.json();
            if (response.ok && data.success) {
                renderNotes(data.results, true);
            } else {
                throw new Error(data.error || 'Search request failed');
            }
        } catch (error) {
            notesList.innerHTML = `<div class="empty-state"><h3>Search Error</h3><p>${error.message}</p></div>`;
        }
    }

    searchBtn.addEventListener('click', performSearch);
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            performSearch();
        }
    });

    clearSearchBtn.addEventListener('click', () => {
        searchInput.value = '';
        clearSearchBtn.style.display = 'none';
        searchStatus.style.display = 'none';
        fetchNotes();
    });

    // Delete Note
    window.deleteNote = async function(noteId) {
        if (!confirm('Are you sure you want to delete this note?')) return;

        try {
            const response = await fetch(`${API_URL}/notes/${noteId}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': `Bearer ${userToken}`,
                    'Accept': 'application/json'
                }
            });

            if (response.status === 401) {
                handleUnauthorized();
                return;
            }

            const data = await response.json();
            if (response.ok && data.success) {
                const noteCard = document.getElementById(`note-${noteId}`);
                noteCard.style.opacity = '0';
                noteCard.style.transform = 'translateY(15px)';
                setTimeout(() => {
                    noteCard.remove();
                    // Refetch or show empty state if no child notes
                    if (notesList.children.length === 0) {
                        fetchNotes();
                    }
                }, 250);
            }
        } catch (error) {
            alert('Failed to delete note: ' + error.message);
        }
    };

    function handleUnauthorized() {
        localStorage.removeItem('token');
        userToken = null;
        showLogin();
        alert('Session expired. Please login again.');
    }

    // Helper functions
    function escapeHTML(str) {
        if (!str) return '';
        return str.replace(/[&<>'"]/g, 
            tag => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                "'": '&#39;',
                '"': '&quot;'
            }[tag] || tag)
        );
    }

    // Run on Load
    init();
</script>
</body>
</html>
