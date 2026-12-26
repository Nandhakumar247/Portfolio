<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $profile['name'] }} — {{ $profile['role'] }}. {{ $profile['tagline'] }}">
    <meta name="author" content="{{ $profile['name'] }}">
    <meta property="og:title" content="{{ $profile['name'] }} — {{ $profile['role'] }}">
    <meta property="og:description" content="{{ $profile['tagline'] }}">
    <meta property="og:type" content="website">
    <title>{{ $profile['name'] }} — {{ $profile['role'] }}</title>

    <script>
        (() => {
            try {
                const stored = localStorage.getItem('theme');
                const prefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;
                const useDark = stored ? stored === 'dark' : !prefersLight;
                document.documentElement.classList.toggle('dark', useDark);
            } catch {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:bg-rose-600 focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white focus:outline-none">
        Skip to content
    </a>

    {{-- Navbar --}}
    <header
        class="sticky top-0 z-40 border-b border-zinc-200/80 bg-[#f7f6f2]/85 backdrop-blur-md dark:border-white/10 dark:bg-[#090b10]/80">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="#top"
                class="flex items-center gap-2.5 text-sm font-semibold tracking-tight text-zinc-900 dark:text-white">
                <span
                    class="flex size-8 items-center justify-center rounded-lg bg-zinc-900 font-mono text-xs font-bold text-white shadow-sm dark:bg-rose-500">
                    {{ $profile['initials'] }}
                </span>
                <span class="hidden sm:inline">{{ $profile['name'] }}</span>
            </a>

            <nav aria-label="Primary navigation" class="hidden items-center gap-6 md:flex">
                <a data-nav-link href="#about"
                    class="text-sm font-medium text-zinc-600 transition-colors hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">About</a>
                <a data-nav-link href="#skills"
                    class="text-sm font-medium text-zinc-600 transition-colors hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Skills</a>
                <a data-nav-link href="#experience"
                    class="text-sm font-medium text-zinc-600 transition-colors hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Experience</a>
                <a data-nav-link href="#projects"
                    class="text-sm font-medium text-zinc-600 transition-colors hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Projects</a>
                <a data-nav-link href="#education"
                    class="text-sm font-medium text-zinc-600 transition-colors hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Education</a>
                <a data-nav-link href="#contact"
                    class="text-sm font-medium text-zinc-600 transition-colors hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Contact</a>
            </nav>

            <div class="flex items-center gap-2">
                <button type="button" data-theme-toggle aria-label="Toggle theme" aria-pressed="true"
                    class="inline-flex size-9 cursor-pointer items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-700 transition hover:border-zinc-300 hover:bg-zinc-50 dark:border-white/10 dark:bg-white/5 dark:text-zinc-300 dark:hover:border-white/20 dark:hover:bg-white/10">
                    <svg class="hidden size-4 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path
                            d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                    </svg>
                    <svg class="size-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                    </svg>
                </button>

                <a href="#contact"
                    class="hidden rounded-lg bg-zinc-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-zinc-800 sm:inline-flex dark:bg-rose-500 dark:hover:bg-rose-400">
                    Hire Me
                </a>

                <button type="button" data-mobile-menu-trigger aria-expanded="false" aria-controls="mobile-nav"
                    aria-label="Toggle navigation menu"
                    class="inline-flex size-9 cursor-pointer items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-700 md:hidden dark:border-white/10 dark:bg-white/5 dark:text-zinc-200">
                    <svg data-icon-open class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg data-icon-close class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6l-12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <nav id="mobile-nav" data-mobile-menu-panel aria-label="Mobile navigation"
            class="hidden border-t border-zinc-200 bg-[#f7f6f2] px-5 py-4 md:hidden dark:border-white/10 dark:bg-[#090b10]">
            <div class="flex flex-col gap-3">
                <a href="#about"
                    class="rounded-lg px-2 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-200/60 dark:text-zinc-300 dark:hover:bg-white/5">About</a>
                <a href="#skills"
                    class="rounded-lg px-2 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-200/60 dark:text-zinc-300 dark:hover:bg-white/5">Skills</a>
                <a href="#experience"
                    class="rounded-lg px-2 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-200/60 dark:text-zinc-300 dark:hover:bg-white/5">Experience</a>
                <a href="#projects"
                    class="rounded-lg px-2 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-200/60 dark:text-zinc-300 dark:hover:bg-white/5">Projects</a>
                <a href="#education"
                    class="rounded-lg px-2 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-200/60 dark:text-zinc-300 dark:hover:bg-white/5">Education</a>
                <a href="#contact"
                    class="rounded-lg px-2 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-200/60 dark:text-zinc-300 dark:hover:bg-white/5">Contact</a>
            </div>
        </nav>
    </header>

    <main id="main-content">
        {{-- Hero Section --}}
        <section id="top" class="relative overflow-hidden border-b border-zinc-200/80 dark:border-white/10">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -top-24 right-0 size-[32rem] rounded-full bg-rose-500/10 blur-3xl dark:bg-rose-500/15"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute bottom-0 -left-24 size-[24rem] rounded-full bg-amber-500/10 blur-3xl dark:bg-amber-500/10"
                aria-hidden="true"></div>

            <div
                class="relative mx-auto grid max-w-6xl items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-12 lg:gap-10 lg:py-24">
                <div class="flex flex-col items-start gap-6 lg:col-span-7">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-emerald-600/20 bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-800 dark:border-emerald-400/25 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <span class="relative flex size-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-500 opacity-75"></span>
                            <span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span>
                        </span>
                        <span>{{ $profile['availability'] }}</span>
                    </div>

                    <div class="flex flex-col gap-3">
                        <p
                            class="font-mono text-xs font-semibold tracking-[0.2em] text-rose-600 uppercase dark:text-rose-400">
                            {{ $profile['role'] }} &middot; {{ $profile['locationShort'] }}
                        </p>
                        <h1
                            class="text-4xl font-bold tracking-tight text-zinc-950 sm:text-5xl lg:text-6xl dark:text-white">
                            {{ $profile['name'] }}
                        </h1>
                        <p class="max-w-xl text-base leading-relaxed text-zinc-600 sm:text-lg dark:text-zinc-300">
                            {{ $profile['tagline'] }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#projects"
                            class="inline-flex items-center gap-2 rounded-xl bg-zinc-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-zinc-800 dark:bg-rose-500 dark:hover:bg-rose-400">
                            <span>View Projects</span>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 5l7 7-7 7" />
                            </svg>
                        </a>
                        <a href="#contact"
                            class="inline-flex items-center gap-2 rounded-xl border border-zinc-300 bg-white px-5 py-3 text-sm font-semibold text-zinc-800 transition hover:border-zinc-400 hover:bg-zinc-50 dark:border-white/15 dark:bg-white/5 dark:text-zinc-100 dark:hover:border-white/30 dark:hover:bg-white/10">
                            Get in Touch
                        </a>
                    </div>

                    <div
                        class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-1 text-sm text-zinc-600 dark:text-zinc-400">
                        <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 transition hover:text-zinc-950 dark:hover:text-white">
                            <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z" />
                            </svg>
                            <span>LinkedIn</span>
                        </a>

                        @if (filled($profile['github']))
                            <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 transition hover:text-zinc-950 dark:hover:text-white">
                                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2Z" />
                                </svg>
                                <span>GitHub</span>
                            </a>
                        @endif

                        <button type="button" data-copy-text="{{ $profile['email'] }}"
                            class="inline-flex cursor-pointer items-center gap-1.5 transition hover:text-zinc-950 dark:hover:text-white">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="9" y="9" width="13" height="13" rx="2" />
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                            </svg>
                            <span>{{ $profile['email'] }}</span>
                        </button>
                    </div>
                </div>

                {{-- Code-styled Profile Card --}}
                <div class="lg:col-span-5">
                    <div
                        class="overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-950 shadow-xl shadow-zinc-950/10 dark:border-white/10 dark:bg-[#0f131c] dark:shadow-black/40">
                        <div class="flex items-center justify-between border-b border-white/10 bg-white/5 px-4 py-3">
                            <div class="flex items-center gap-1.5" aria-hidden="true">
                                <span class="size-2.5 rounded-full bg-rose-500/80"></span>
                                <span class="size-2.5 rounded-full bg-amber-400/80"></span>
                                <span class="size-2.5 rounded-full bg-emerald-400/80"></span>
                            </div>
                            <span class="font-mono text-[11px] text-zinc-400">app/Profile/Developer.php</span>
                            <span class="font-mono text-[10px] text-emerald-400">PHP 8.x</span>
                        </div>
                        <pre
                            class="overflow-hidden whitespace-pre-wrap break-words p-5 font-mono text-[11.5px] leading-relaxed text-zinc-200 sm:text-[12.5px]"><code><span class="text-rose-400">return</span> [
    <span class="text-emerald-300">'name'</span>       =&gt; <span class="text-amber-200">'Nandhakumar Ganapathy'</span>,
    <span class="text-emerald-300">'role'</span>       =&gt; <span class="text-amber-200">'Laravel Developer'</span>,
    <span class="text-emerald-300">'experience'</span> =&gt; <span class="text-amber-200">'3+ years'</span>,
    <span class="text-emerald-300">'location'</span>   =&gt; <span class="text-amber-200">'Salem, Tamil Nadu'</span>,
    <span class="text-emerald-300">'backend'</span>    =&gt; [
        <span class="text-amber-200">'Laravel v8–13'</span>, <span class="text-amber-200">'PHP'</span>, <span class="text-amber-200">'MySQL'</span>,
    ],
    <span class="text-emerald-300">'frontend'</span>   =&gt; [
        <span class="text-amber-200">'React.js'</span>, <span class="text-amber-200">'Tailwind'</span>, <span class="text-amber-200">'Flutter'</span>,
    ],
    <span class="text-emerald-300">'cloud'</span>      =&gt; [<span class="text-amber-200">'AWS SES'</span>, <span class="text-amber-200">'AWS SNS'</span>],
    <span class="text-emerald-300">'focus'</span>      =&gt; [
        <span class="text-amber-200">'RESTful APIs'</span>,
        <span class="text-amber-200">'HRMS &amp; FinTech Workflows'</span>,
        <span class="text-amber-200">'AI-Integrated Apps'</span>,
    ],
];</code></pre>
                    </div>
                </div>
            </div>

            {{-- Stats Strip --}}
            <div class="relative border-t border-zinc-200/80 bg-white/50 dark:border-white/10 dark:bg-white/[0.02]">
                <div
                    class="mx-auto grid max-w-6xl grid-cols-2 divide-x divide-y divide-zinc-200/80 sm:grid-cols-4 sm:divide-y-0 dark:divide-white/10">
                    @foreach ($stats as $stat)
                        <div class="flex flex-col gap-1 px-5 py-6 sm:px-8">
                            <span
                                class="font-mono text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">{{ $stat['value'] }}</span>
                            <span
                                class="text-xs font-semibold tracking-wider text-rose-600 uppercase dark:text-rose-400">{{ $stat['label'] }}</span>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ $stat['detail'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- About Section --}}
        <section id="about" class="mx-auto max-w-6xl px-5 py-20 sm:px-8">
            <div class="reveal grid gap-12 lg:grid-cols-12">
                <div class="flex flex-col gap-3 lg:col-span-4">
                    <span
                        class="font-mono text-xs font-semibold tracking-[0.2em] text-rose-600 uppercase dark:text-rose-400">01
                        / About</span>
                    <h2 class="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">
                        Pragmatic backend engineering meets modern UI.
                    </h2>
                </div>
                <div class="flex flex-col gap-8 lg:col-span-8">
                    <p class="text-base leading-relaxed text-zinc-600 sm:text-lg dark:text-zinc-300">
                        {{ $profile['summary'] }}
                    </p>
                    <div class="grid gap-4 sm:grid-cols-3">
                        @foreach ($pillars as $pillar)
                            <div
                                class="flex flex-col gap-3 rounded-2xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-300 dark:border-white/10 dark:bg-white/[0.03] dark:hover:border-white/20">
                                <div
                                    class="flex size-10 items-center justify-center rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400">
                                    @if ($pillar['icon'] === 'api')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="m18 16 4-4-4-4M6 8l-4 4 4 4M14.5 4l-5 16" />
                                        </svg>
                                    @elseif ($pillar['icon'] === 'cloud')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />
                                        </svg>
                                    @else
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path
                                                d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8" />
                                        </svg>
                                    @endif
                                </div>
                                <h3 class="text-sm font-semibold text-zinc-950 dark:text-white">{{ $pillar['title'] }}
                                </h3>
                                <p class="text-xs leading-relaxed text-zinc-600 dark:text-zinc-400">
                                    {{ $pillar['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Skills Section --}}
        <section id="skills"
            class="border-y border-zinc-200/80 bg-white/40 py-20 dark:border-white/10 dark:bg-white/[0.015]">
            <div class="mx-auto flex max-w-6xl flex-col gap-10 px-5 sm:px-8">
                <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div class="flex flex-col gap-2">
                        <span
                            class="font-mono text-xs font-semibold tracking-[0.2em] text-rose-600 uppercase dark:text-rose-400">02
                            / Technical Skills</span>
                        <h2 class="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">Stack &amp; Tooling
                        </h2>
                    </div>

                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter skills by category">
                        @foreach ([
        'all' => 'All',
        'backend' => 'Backend & DB',
        'frontend' => 'Frontend & Mobile',
        'cloud' => 'Cloud & Tools',
        'ai' => 'AI Tools',
    ] as $key => $label)
                            <button type="button" data-filter-group="skills"
                                data-skill-filter="{{ $key }}"
                                aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}"
                                class="cursor-pointer rounded-full border px-3.5 py-1.5 text-xs font-medium transition {{ $key === 'all' ? 'border-zinc-900 bg-zinc-900 text-white dark:border-white dark:bg-white dark:text-zinc-950' : 'border-zinc-200 bg-white/70 text-zinc-600 hover:border-zinc-400 dark:border-white/10 dark:bg-white/5 dark:text-zinc-300 dark:hover:border-white/25' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="reveal grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($skillGroups as $group)
                        <article data-skill-category="{{ $group['category'] }}"
                            class="flex flex-col gap-4 rounded-2xl border border-zinc-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-zinc-300 hover:shadow-md dark:border-white/10 dark:bg-[#0f131c] dark:hover:border-white/20 dark:hover:shadow-none">
                            <div class="flex flex-col gap-1">
                                <h3 class="text-base font-semibold text-zinc-950 dark:text-white">
                                    {{ $group['title'] }}</h3>
                                <p class="text-xs leading-relaxed text-zinc-500 dark:text-zinc-400">
                                    {{ $group['description'] }}</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($group['items'] as $item)
                                    <span
                                        class="rounded-lg border border-zinc-200 bg-zinc-50 px-2.5 py-1 font-mono text-xs text-zinc-800 dark:border-white/10 dark:bg-white/5 dark:text-zinc-200">
                                        {{ $item }}
                                    </span>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Experience Section --}}
        <section id="experience" class="mx-auto max-w-6xl px-5 py-20 sm:px-8">
            <div class="reveal flex flex-col gap-10">
                <div class="flex flex-col gap-2">
                    <span
                        class="font-mono text-xs font-semibold tracking-[0.2em] text-rose-600 uppercase dark:text-rose-400">03
                        / Experience</span>
                    <h2 class="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">Work History</h2>
                </div>

                <div
                    class="relative flex flex-col gap-8 before:absolute before:top-2 before:bottom-2 before:left-[11px] before:w-px before:bg-zinc-200 dark:before:bg-white/10">
                    @foreach ($experiences as $index => $exp)
                        <article class="relative pl-10">
                            <span
                                class="absolute top-2 left-0 flex size-6 items-center justify-center rounded-full border-4 border-[#f7f6f2] {{ $exp['current'] ? 'bg-emerald-500' : 'bg-zinc-400 dark:bg-zinc-600' }} dark:border-[#090b10]"
                                aria-hidden="true"></span>

                            <div
                                class="flex flex-col gap-5 rounded-2xl border border-zinc-200 bg-white p-6 sm:p-7 dark:border-white/10 dark:bg-[#0f131c]">
                                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                    <div class="flex flex-col gap-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-lg font-bold text-zinc-950 dark:text-white">
                                                {{ $exp['role'] }}</h3>
                                            <span
                                                class="rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $exp['current'] ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-zinc-100 text-zinc-600 dark:bg-white/10 dark:text-zinc-300' }}">
                                                {{ $exp['type'] }}
                                            </span>
                                        </div>
                                        <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                            {{ $exp['company'] }} &middot; <span
                                                class="text-zinc-500 dark:text-zinc-400">{{ $exp['location'] }}</span>
                                        </p>
                                    </div>
                                    <span
                                        class="shrink-0 font-mono text-xs font-medium text-zinc-500 dark:text-zinc-400">
                                        {{ $exp['period'] }}
                                    </span>
                                </div>

                                <ul id="exp-list-{{ $index }}"
                                    class="flex flex-col gap-2.5 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
                                    @foreach ($exp['highlights'] as $itemIndex => $highlight)
                                        @php
                                            $isExtra = count($exp['highlights']) > 7 && $itemIndex >= 6;
                                        @endphp
                                        <li @if ($isExtra) data-exp-extra @endif
                                            class="{{ $isExtra ? 'hidden ' : '' }}flex items-start gap-2.5">
                                            <span class="mt-2 size-1.5 shrink-0 rounded-full bg-rose-500"
                                                aria-hidden="true"></span>
                                            <span>{{ $highlight }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                @if (count($exp['highlights']) > 7)
                                    <div>
                                        <button type="button" data-exp-toggle
                                            data-exp-total="{{ count($exp['highlights']) }}" aria-expanded="false"
                                            aria-controls="exp-list-{{ $index }}"
                                            class="cursor-pointer font-mono text-xs font-medium text-rose-600 transition hover:text-rose-500 dark:text-rose-400 dark:hover:text-rose-300">
                                            Show all {{ count($exp['highlights']) }} responsibilities
                                        </button>
                                    </div>
                                @endif

                                <div class="flex flex-wrap gap-2 border-t border-zinc-100 pt-4 dark:border-white/10">
                                    @foreach ($exp['tags'] as $tag)
                                        <span
                                            class="rounded-md bg-zinc-100 px-2.5 py-1 font-mono text-[11px] text-zinc-700 dark:bg-white/5 dark:text-zinc-300">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Projects Section --}}
        <section id="projects"
            class="border-y border-zinc-200/80 bg-white/40 py-20 dark:border-white/10 dark:bg-white/[0.015]">
            <div class="mx-auto flex max-w-6xl flex-col gap-10 px-5 sm:px-8">
                <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div class="flex flex-col gap-2">
                        <span
                            class="font-mono text-xs font-semibold tracking-[0.2em] text-rose-600 uppercase dark:text-rose-400">04
                            / Projects</span>
                        <h2 class="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">Selected Systems
                            &amp; Applications</h2>
                    </div>

                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter projects by technology">
                        @foreach ([
        'all' => 'All',
        'laravel' => 'Laravel',
        'react' => 'React',
        'aws' => 'AWS',
        'flutter' => 'Flutter',
        'apis' => 'APIs',
    ] as $key => $label)
                            <button type="button" data-filter-group="projects"
                                data-project-filter="{{ $key }}"
                                aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}"
                                class="cursor-pointer rounded-full border px-3.5 py-1.5 text-xs font-medium transition {{ $key === 'all' ? 'border-zinc-900 bg-zinc-900 text-white dark:border-white dark:bg-white dark:text-zinc-950' : 'border-zinc-200 bg-white/70 text-zinc-600 hover:border-zinc-400 dark:border-white/10 dark:bg-white/5 dark:text-zinc-300 dark:hover:border-white/25' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                @php
                    $accentStyles = [
                        'rose' => 'bg-rose-500/10 text-rose-700 dark:text-rose-300',
                        'amber' => 'bg-amber-500/10 text-amber-800 dark:text-amber-300',
                        'sky' => 'bg-sky-500/10 text-sky-800 dark:text-sky-300',
                        'emerald' => 'bg-emerald-500/10 text-emerald-800 dark:text-emerald-300',
                        'indigo' => 'bg-indigo-500/10 text-indigo-800 dark:text-indigo-300',
                    ];
                @endphp

                <div class="reveal grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <article data-project-tags="{{ implode(' ', $project['filters']) }}"
                            class="group flex flex-col justify-between gap-6 rounded-2xl border border-zinc-200 bg-white p-6 transition hover:-translate-y-1 hover:border-rose-500/40 hover:shadow-lg hover:shadow-zinc-950/5 dark:border-white/10 dark:bg-[#0f131c] dark:hover:border-rose-500/40 dark:hover:shadow-none {{ $loop->first ? 'md:col-span-2 lg:col-span-2' : '' }}">
                            <div class="flex flex-col gap-4">
                                <div class="flex items-center justify-between gap-3">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $accentStyles[$project['accent']] ?? $accentStyles['rose'] }}">
                                        {{ $project['category'] }}
                                    </span>
                                    <span class="font-mono text-xs text-zinc-400">{{ $project['number'] }}</span>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <h3 class="text-xl font-bold tracking-tight text-zinc-950 dark:text-white">
                                        {{ $project['title'] }}
                                    </h3>
                                    <p class="font-mono text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $project['subtitle'] }}</p>
                                </div>

                                <p class="text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
                                    {{ $project['summary'] }}
                                </p>

                                @if (!empty($project['hasFlowDiagram']))
                                    <div
                                        class="rounded-xl border border-amber-500/20 bg-amber-500/5 px-3 py-2.5 font-mono text-[10.5px] text-amber-900 dark:text-amber-200">
                                        App &rarr; AWS SES &rarr; SNS Webhook &rarr; Laravel Logs &amp; Suppression
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-col gap-4 border-t border-zinc-100 pt-4 dark:border-white/10">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($project['stack'] as $tech)
                                        <span
                                            class="rounded-md bg-zinc-100 px-2 py-0.5 font-mono text-[11px] text-zinc-700 dark:bg-white/5 dark:text-zinc-300">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>

                                <button type="button" data-open-modal="modal-{{ $project['id'] }}"
                                    class="inline-flex w-fit cursor-pointer items-center gap-1.5 text-sm font-semibold text-rose-600 transition group-hover:gap-2.5 hover:text-rose-500 dark:text-rose-400 dark:hover:text-rose-300">
                                    <span>View Details</span>
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M5 12h14M13 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Education & Languages --}}
        <section id="education" class="mx-auto max-w-6xl px-5 py-20 sm:px-8">
            <div class="reveal grid gap-12 lg:grid-cols-12">
                <div class="flex flex-col gap-6 lg:col-span-8">
                    <div class="flex flex-col gap-2">
                        <span
                            class="font-mono text-xs font-semibold tracking-[0.2em] text-rose-600 uppercase dark:text-rose-400">05
                            / Education</span>
                        <h2 class="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">Academic Background
                        </h2>
                    </div>

                    <div class="flex flex-col gap-4">
                        @foreach ($education as $edu)
                            <div
                                class="flex flex-col justify-between gap-3 rounded-2xl border border-zinc-200 bg-white p-5 sm:flex-row sm:items-center dark:border-white/10 dark:bg-[#0f131c]">
                                <div class="flex flex-col gap-1">
                                    <h3 class="text-base font-semibold text-zinc-950 dark:text-white">
                                        {{ $edu['degree'] }}</h3>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ $edu['institution'] }},
                                        {{ $edu['location'] }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-2 sm:flex-col sm:items-end sm:gap-1">
                                    <span
                                        class="rounded-full bg-rose-500/10 px-2.5 py-0.5 font-mono text-xs font-semibold text-rose-700 dark:text-rose-300">{{ $edu['score'] }}</span>
                                    <span
                                        class="font-mono text-xs text-zinc-500 dark:text-zinc-400">{{ $edu['year'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-6 lg:col-span-4">
                    <div class="flex flex-col gap-2">
                        <span
                            class="font-mono text-xs font-semibold tracking-[0.2em] text-rose-600 uppercase dark:text-rose-400">Languages</span>
                        <h2 class="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">Communication</h2>
                    </div>

                    <div class="flex flex-col gap-3">
                        @foreach ($languages as $lang)
                            <div
                                class="flex items-center justify-between rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0f131c]">
                                <span
                                    class="text-base font-semibold text-zinc-950 dark:text-white">{{ $lang['name'] }}</span>
                                <span
                                    class="font-mono text-xs text-zinc-500 dark:text-zinc-400">{{ $lang['note'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div
                        class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0f131c]">
                        <p
                            class="font-mono text-[11px] font-semibold tracking-wider text-zinc-500 uppercase dark:text-zinc-400">
                            Location</p>
                        <p class="mt-1.5 text-sm font-medium text-zinc-900 dark:text-zinc-100">
                            {{ $profile['location'] }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Contact Section --}}
        <section id="contact"
            class="border-t border-zinc-200/80 bg-white/40 py-20 dark:border-white/10 dark:bg-white/[0.015]">
            <div class="mx-auto grid max-w-6xl gap-12 px-5 sm:px-8 lg:grid-cols-12">
                <div class="reveal flex flex-col gap-6 lg:col-span-5">
                    <div class="flex flex-col gap-2">
                        <span
                            class="font-mono text-xs font-semibold tracking-[0.2em] text-rose-600 uppercase dark:text-rose-400">06
                            / Contact</span>
                        <h2 class="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">Let's build
                            something reliable.</h2>
                        <p class="text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
                            Looking for a Laravel Developer for backend APIs, HRMS/FinTech workflows, AWS SES &amp; SNS
                            pipelines, or full-stack web apps? Reach out directly.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3">
                        <div
                            class="flex items-center justify-between gap-3 rounded-xl border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-[#0f131c]">
                            <div class="min-w-0">
                                <p class="font-mono text-[11px] text-zinc-500 uppercase dark:text-zinc-400">Email</p>
                                <a href="mailto:{{ $profile['email'] }}"
                                    class="block truncate text-sm font-semibold text-zinc-950 hover:text-rose-600 dark:text-white dark:hover:text-rose-400">
                                    {{ $profile['email'] }}
                                </a>
                            </div>
                            <button type="button" data-copy-text="{{ $profile['email'] }}"
                                class="shrink-0 cursor-pointer rounded-lg border border-zinc-200 px-2.5 py-1.5 font-mono text-xs font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white/10">
                                Copy
                            </button>
                        </div>

                        <div
                            class="flex items-center justify-between gap-3 rounded-xl border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-[#0f131c]">
                            <div>
                                <p class="font-mono text-[11px] text-zinc-500 uppercase dark:text-zinc-400">Phone</p>
                                <a href="tel:{{ $profile['phoneHref'] }}"
                                    class="text-sm font-semibold text-zinc-950 hover:text-rose-600 dark:text-white dark:hover:text-rose-400">
                                    {{ $profile['phone'] }}
                                </a>
                            </div>
                            <button type="button" data-copy-text="{{ $profile['phone'] }}"
                                class="shrink-0 cursor-pointer rounded-lg border border-zinc-200 px-2.5 py-1.5 font-mono text-xs font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white/10">
                                Copy
                            </button>
                        </div>

                        <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-between gap-3 rounded-xl border border-zinc-200 bg-white p-4 transition hover:border-rose-500/40 dark:border-white/10 dark:bg-[#0f131c] dark:hover:border-rose-500/40">
                            <div class="min-w-0">
                                <p class="font-mono text-[11px] text-zinc-500 uppercase dark:text-zinc-400">LinkedIn
                                </p>
                                <p class="truncate text-sm font-semibold text-zinc-950 dark:text-white">
                                    {{ $profile['linkedinLabel'] }}</p>
                            </div>
                            <svg class="size-4 shrink-0 text-zinc-400" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 17 17 7M7 7h10v10" />
                            </svg>
                        </a>

                        @if (filled($profile['github']))
                            <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer"
                                class="flex items-center justify-between gap-3 rounded-xl border border-zinc-200 bg-white p-4 transition hover:border-rose-500/40 dark:border-white/10 dark:bg-[#0f131c] dark:hover:border-rose-500/40">
                                <div class="min-w-0">
                                    <p class="font-mono text-[11px] text-zinc-500 uppercase dark:text-zinc-400">GitHub
                                    </p>
                                    <p class="truncate text-sm font-semibold text-zinc-950 dark:text-white">
                                        {{ str_replace(['https://', 'http://'], '', $profile['github']) }}</p>
                                </div>
                                <svg class="size-4 shrink-0 text-zinc-400" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M7 17 17 7M7 7h10v10" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="reveal lg:col-span-7">
                    <form data-mailto-form data-recipient="{{ $profile['email'] }}"
                        class="flex flex-col gap-5 rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 dark:border-white/10 dark:bg-[#0f131c]">
                        <div class="flex flex-col gap-1">
                            <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Send a Quick Message</h3>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Opens your default email client
                                pre-addressed to {{ $profile['email'] }}.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-1.5 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                Your Name
                                <input type="text" name="sender_name" required placeholder="Priya Sharma"
                                    class="rounded-xl border border-zinc-300 bg-zinc-50 px-3.5 py-2.5 text-sm text-zinc-950 placeholder:text-zinc-400 focus:border-rose-500 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-zinc-500">
                            </label>
                            <label class="flex flex-col gap-1.5 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                Your Email
                                <input type="email" name="sender_email" required placeholder="you@company.com"
                                    class="rounded-xl border border-zinc-300 bg-zinc-50 px-3.5 py-2.5 text-sm text-zinc-950 placeholder:text-zinc-400 focus:border-rose-500 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-zinc-500">
                            </label>
                        </div>

                        <label class="flex flex-col gap-1.5 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                            Subject
                            <input type="text" name="subject" placeholder="Laravel Developer Opportunity"
                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3.5 py-2.5 text-sm text-zinc-950 placeholder:text-zinc-400 focus:border-rose-500 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-zinc-500">
                        </label>

                        <label class="flex flex-col gap-1.5 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                            Message
                            <textarea name="message" rows="4" required placeholder="Hi Nandhakumar, I'd like to discuss a Laravel role..."
                                class="resize-y rounded-xl border border-zinc-300 bg-zinc-50 px-3.5 py-2.5 text-sm text-zinc-950 placeholder:text-zinc-400 focus:border-rose-500 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-zinc-500"></textarea>
                        </label>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <button type="submit"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-zinc-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-zinc-800 dark:bg-rose-500 dark:hover:bg-rose-400">
                                <span>Open Email Draft</span>
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z" />
                                </svg>
                            </button>
                            <span class="font-mono text-[11px] text-zinc-400">Works offline &amp; on static
                                hosts</span>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-zinc-200/80 py-8 dark:border-white/10">
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-5 text-xs text-zinc-500 sm:flex-row sm:px-8 dark:text-zinc-400">
            <p>&copy; {{ date('Y') }} {{ $profile['name'] }}. Built with Laravel &amp; Tailwind CSS.</p>
            <div class="flex items-center gap-5">
                <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer"
                    class="hover:text-zinc-900 dark:hover:text-white">LinkedIn</a>
                @if (filled($profile['github']))
                    <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer"
                        class="hover:text-zinc-900 dark:hover:text-white">GitHub</a>
                @endif
                <a href="mailto:{{ $profile['email'] }}" class="hover:text-zinc-900 dark:hover:text-white">Email</a>
                <a href="#top" class="hover:text-zinc-900 dark:hover:text-white">Back to top &uarr;</a>
            </div>
        </div>
    </footer>

    {{-- Project Detail Modals --}}
    @foreach ($projects as $project)
        <dialog id="modal-{{ $project['id'] }}" class="project-modal"
            aria-labelledby="modal-title-{{ $project['id'] }}">
            <div
                class="modal-panel flex max-h-[calc(100dvh-2.5rem)] flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-2xl dark:border-white/15 dark:bg-[#0f131c]">
                <div
                    class="flex items-start justify-between gap-4 border-b border-zinc-200 px-6 py-5 dark:border-white/10">
                    <div class="flex flex-col gap-1">
                        <span
                            class="font-mono text-[11px] font-semibold tracking-wider text-rose-600 uppercase dark:text-rose-400">
                            {{ $project['number'] }} &middot; {{ $project['category'] }}
                        </span>
                        <h3 id="modal-title-{{ $project['id'] }}"
                            class="text-xl font-bold text-zinc-950 dark:text-white">
                            {{ $project['title'] }}
                        </h3>
                        <p class="font-mono text-xs text-zinc-500 dark:text-zinc-400">{{ $project['subtitle'] }}</p>
                    </div>
                    <button type="button" data-close-modal aria-label="Close project details"
                        class="inline-flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-zinc-200 text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-900 dark:border-white/10 dark:text-zinc-400 dark:hover:bg-white/10 dark:hover:text-white">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex flex-col gap-6 overflow-y-auto px-6 py-6">
                    <p class="text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
                        {{ $project['summary'] }}
                    </p>

                    @if (!empty($project['hasFlowDiagram']))
                        <div class="flex flex-col gap-2 rounded-xl border border-amber-500/20 bg-amber-500/5 p-4">
                            <p
                                class="font-mono text-[11px] font-semibold tracking-wider text-amber-800 uppercase dark:text-amber-300">
                                Webhook Event Pipeline</p>
                            <svg viewBox="0 0 640 84" class="h-auto w-full" role="img"
                                aria-label="Flow from Laravel App to AWS SES to AWS SNS Webhooks to Laravel Event Logger and Suppression">
                                <rect x="4" y="16" width="128" height="52" rx="10"
                                    class="fill-white stroke-zinc-300 dark:fill-zinc-900 dark:stroke-white/20"
                                    stroke-width="1.5" />
                                <text x="68" y="38" text-anchor="middle"
                                    class="fill-zinc-900 font-mono text-[11px] font-bold dark:fill-white">Laravel
                                    App</text>
                                <text x="68" y="54" text-anchor="middle"
                                    class="fill-zinc-500 font-mono text-[9.5px] dark:fill-zinc-400">API / Queue</text>

                                <path d="M134 42h30m-5-5 5 5-5 5" class="stroke-amber-600 dark:stroke-amber-400"
                                    stroke-width="1.8" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round" />

                                <rect x="168" y="16" width="128" height="52" rx="10"
                                    class="fill-white stroke-amber-400/70 dark:fill-zinc-900 dark:stroke-amber-400/50"
                                    stroke-width="1.5" />
                                <text x="232" y="38" text-anchor="middle"
                                    class="fill-zinc-900 font-mono text-[11px] font-bold dark:fill-white">AWS
                                    SES</text>
                                <text x="232" y="54" text-anchor="middle"
                                    class="fill-zinc-500 font-mono text-[9.5px] dark:fill-zinc-400">Config Sets /
                                    Tags</text>

                                <path d="M298 42h30m-5-5 5 5-5 5" class="stroke-amber-600 dark:stroke-amber-400"
                                    stroke-width="1.8" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round" />

                                <rect x="332" y="16" width="128" height="52" rx="10"
                                    class="fill-white stroke-amber-400/70 dark:fill-zinc-900 dark:stroke-amber-400/50"
                                    stroke-width="1.5" />
                                <text x="396" y="38" text-anchor="middle"
                                    class="fill-zinc-900 font-mono text-[11px] font-bold dark:fill-white">AWS
                                    SNS</text>
                                <text x="396" y="54" text-anchor="middle"
                                    class="fill-zinc-500 font-mono text-[9.5px] dark:fill-zinc-400">6 Event
                                    Webhooks</text>

                                <path d="M462 42h30m-5-5 5 5-5 5" class="stroke-amber-600 dark:stroke-amber-400"
                                    stroke-width="1.8" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round" />

                                <rect x="496" y="16" width="140" height="52" rx="10"
                                    class="fill-white stroke-rose-400/70 dark:fill-zinc-900 dark:stroke-rose-400/50"
                                    stroke-width="1.5" />
                                <text x="566" y="38" text-anchor="middle"
                                    class="fill-zinc-900 font-mono text-[11px] font-bold dark:fill-white">Monitor &amp;
                                    Log</text>
                                <text x="566" y="54" text-anchor="middle"
                                    class="fill-zinc-500 font-mono text-[9.5px] dark:fill-zinc-400">Suppression
                                    List</text>
                            </svg>
                            <p class="font-mono text-[10.5px] text-zinc-600 dark:text-zinc-400">
                                Events: Delivery &middot; Bounce &middot; Complaint &middot; Open &middot; Click
                                &middot; Reject
                            </p>
                        </div>
                    @endif

                    <div class="flex flex-col gap-3">
                        <h4
                            class="font-mono text-xs font-semibold tracking-wider text-zinc-500 uppercase dark:text-zinc-400">
                            Key Contributions</h4>
                        <ul class="flex flex-col gap-2.5 text-sm leading-relaxed text-zinc-700 dark:text-zinc-300">
                            @foreach ($project['highlights'] as $highlight)
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-2 size-1.5 shrink-0 rounded-full bg-rose-500"
                                        aria-hidden="true"></span>
                                    <span>{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($project['stack'] as $tech)
                            <span
                                class="rounded-lg border border-zinc-200 bg-zinc-50 px-2.5 py-1 font-mono text-xs text-zinc-800 dark:border-white/10 dark:bg-white/5 dark:text-zinc-200">
                                {{ $tech }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </dialog>
    @endforeach

    {{-- Toast Notification --}}
    <div id="portfolio-toast" role="status" aria-live="polite"
        class="pointer-events-none fixed right-5 bottom-5 z-50 translate-y-2 rounded-xl border border-white/10 bg-zinc-900 px-4 py-2.5 font-mono text-xs text-white opacity-0 shadow-lg transition-all duration-200 dark:bg-white dark:text-zinc-950">
    </div>
</body>

</html>
