{{-- resources/views/partials/seo-links.blade.php (front-pages/partials/seo-links.blade.php in your project)
Usage, just before </main> / the footer:
@include('front-pages.partials.seo-links', ['seoType' => 'destination', 'seoId' => $destination->id])
seoType: package | category | subcategory | destination | attraction | activity | blog | hotel
--}}
@php
    $seoSection = \App\Models\SeoLinkSection::forPage($seoType ?? '', $seoId ?? 0);
    $uid = 'seol-' . ($seoSection->id ?? 0);
@endphp

@if($seoSection)
    <section class="seol" id="{{ $uid }}" aria-label="{{ strip_tags(str_replace(['{', '}'], '', $seoSection->title)) }}">
        <div class="container">

            <h2 class="seol-title">
                {!! preg_replace('/\{(.+?)\}/', '<span class="seol-accent">$1</span>', e($seoSection->title)) !!}
            </h2>

            @if($seoSection->tabs->count() > 1)
                <div class="seol-tabs" role="tablist">
                    @foreach($seoSection->tabs as $i => $tab)
                        <button type="button" role="tab" class="seol-tab {{ $i === 0 ? 'is-active' : '' }}"
                            data-target="{{ $uid }}-{{ $i }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $tab->label }}</button>
                    @endforeach
                </div>
            @endif

            {{-- Every panel is in the HTML so all links are crawlable; JS only toggles visibility --}}
            @foreach($seoSection->tabs as $i => $tab)
                <div class="seol-panel {{ $i === 0 ? 'is-active' : '' }}" id="{{ $uid }}-{{ $i }}" role="tabpanel">
                    @if($seoSection->tabs->count() === 1)
                        <h3 class="seol-single-label">{{ $tab->label }}</h3>
                    @endif
                    <ul class="seol-chips">
                        @foreach($tab->links as $link)
                            <li>
                                <a href="{{ $link->url }}" class="seol-chip" @if($link->isExternal()) target="_blank" rel="noopener"
                                @endif><span>{{ $link->label }}</span>
                                    <svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                                        <path d="M3 9l6-6M4 3h5v5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

        </div>
    </section>

    <style>
        /* Uses the site's own tokens (--primary, --text, --black, --border, --gray-sec) and .container */
        .seol {
            padding: 70px 0;
            background: var(--white)
        }

        .seol .seol-title {
            font-family: "Poppins", sans-serif;
            font-size: 36px;
            line-height: 1.2;
            font-weight: 600;
            color: var(--black);
            margin: 0 0 28px;
            text-align: left
        }

        .seol .seol-accent {
            font-size: inherit;
            font-weight: inherit;
            font-family: inherit;
            color: var(--primary);
            margin: 0 0 0 4px
        }

        /* Tabs: 5 per row, extra tabs wrap to the next row */
        .seol .seol-tabs {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            column-gap: 16px;
            row-gap: 8px;
            margin-bottom: 26px;
            overflow: visible
        }

        .seol .seol-tab {
            appearance: none;
            background: none;
            border: 0;
            border-bottom: 2px solid var(--border);
            width: 100%;
            min-width: 0;
            height: 100%;
            padding: 12px 4px;
            text-align: left;
            white-space: normal;
            overflow-wrap: anywhere;
            font-family: "Poppins", sans-serif;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.35;
            color: var(--text);
            cursor: pointer;
            transition: color .2s ease, border-color .2s ease
        }

        .seol .seol-tab:hover {
            color: var(--black)
        }

        .seol .seol-tab.is-active {
            color: var(--black);
            border-bottom-color: var(--primary)
        }

        .seol .seol-single-label {
            font-family: "Poppins", sans-serif;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.3;
            color: var(--text);
            margin: 0 0 16px
        }

        /* Links: 5 per row */
        .seol .seol-chips {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px
        }

        .seol .seol-chips li {
            display: flex;
            min-width: 0;
            padding: 0;
            margin: 0;
            font-size: inherit
        }

        .seol .seol-chip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            min-width: 0;
            padding: 12px 14px;
            background: var(--white);
            border: 1px solid rgba(0, 0, 0, .12);
            border-radius: 10px;
            font-family: "Poppins", sans-serif;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.35;
            color: var(--black);
            transition: border-color .2s ease, color .2s ease, background-color .2s ease
        }

        .seol .seol-chip span {
            min-width: 0;
            font: inherit;
            color: inherit;
            overflow-wrap: anywhere
        }

        .seol .seol-chip svg {
            flex: none;
            opacity: .55;
            transition: opacity .2s ease
        }

        .seol .seol-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--gray-sec)
        }

        .seol .seol-chip:hover svg {
            opacity: 1
        }

        .seol .seol-tab:focus-visible,
        .seol .seol-chip:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px
        }

        /* No JS: every panel stays visible (and crawlable) */
        .seol.seol-js .seol-panel {
            display: none
        }

        .seol.seol-js .seol-panel.is-active {
            display: block
        }

        @media(max-width:1366px) {
            .seol {
                padding: 64px 0
            }
        }

        @media(max-width:1280px) {
            .seol .seol-title {
                font-size: 34px
            }
        }

        @media(max-width:1024px) {
            .seol {
                padding: 50px 0
            }
        }

        @media(max-width:991px) {
            .seol .seol-title {
                font-size: 30px
            }

            .seol .seol-tabs,
            .seol .seol-chips {
                grid-template-columns: repeat(3, minmax(0, 1fr))
            }
        }

        @media(max-width:768px) {
            .seol {
                padding: 40px 0
            }
        }

        @media(max-width:575px) {
            .seol .seol-title {
                font-size: 26px;
                margin-bottom: 20px
            }

            .seol .seol-tabs,
            .seol .seol-chips {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                column-gap: 8px
            }

            .seol .seol-tabs {
                margin-bottom: 20px
            }

            .seol .seol-tab {
                font-size: 13px;
                padding: 10px 4px
            }

            .seol .seol-chips {
                gap: 8px
            }

            .seol .seol-chip {
                padding: 10px 12px;
                font-size: 13px;
                border-radius: 8px
            }
        }

        @media(max-width:360px) {
            .seol .seol-chips {
                grid-template-columns: minmax(0, 1fr)
            }
        }

        @media(prefers-reduced-motion:reduce) {

            .seol .seol-chip,
            .seol .seol-tab {
                transition: none
            }
        }
    </style>

    <script>
        (function () {
            var root = document.getElementById(@json($uid));
            if (!root) return;
            root.classList.add('seol-js');
            root.querySelectorAll('.seol-tab').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    root.querySelectorAll('.seol-tab').forEach(function (b) { b.classList.remove('is-active'); b.setAttribute('aria-selected', 'false'); });
                    root.querySelectorAll('.seol-panel').forEach(function (p) { p.classList.remove('is-active'); });
                    btn.classList.add('is-active');
                    btn.setAttribute('aria-selected', 'true');
                    document.getElementById(btn.dataset.target).classList.add('is-active');
                });
            });
        })();
    </script>
@endif