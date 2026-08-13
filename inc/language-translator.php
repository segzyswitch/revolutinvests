<?php
/**
 * language-translator.php
 *
 * Include near the bottom of your page:
 *
 * <?php include 'language-translator.php'; ?>
 */
?>

<!-- =========================================================
     LANGUAGE SWITCHER
========================================================= -->

<div
    id="mx-lang-switcher"
    class="mx-lang-switcher"
    style="display:none;"
>
    <div class="mx-lang-icon" aria-hidden="true">
        <svg
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <circle
                cx="12"
                cy="12"
                r="9"
                stroke="currentColor"
                stroke-width="1.7"
            />

            <path
                d="M3 12H21"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
            />

            <path
                d="M12 3C14.2 5.4 15.3 8.4 15.3 12C15.3 15.6 14.2 18.6 12 21"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
            />

            <path
                d="M12 3C9.8 5.4 8.7 8.4 8.7 12C8.7 15.6 9.8 18.6 12 21"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
            />
        </svg>
    </div>

    <div class="mx-lang-content">

        <span class="mx-lang-label">
            Language
        </span>

        <select
            id="mx-lang-select"
            class="mx-lang-select"
            aria-label="Select language"
        ></select>

    </div>

    <div class="mx-lang-arrow" aria-hidden="true">
        <svg
            viewBox="0 0 20 20"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <path
                d="M5 7.5L10 12.5L15 7.5"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </svg>
    </div>
</div>


<!-- Google Translate target -->
<div
    id="google_translate_element"
    class="mx-lang-google"
></div>


<style>

/*
|--------------------------------------------------------------------------
| Hide Google Translate UI
|--------------------------------------------------------------------------
*/

#google_translate_element.mx-lang-google {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    overflow: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
    left: -99999px !important;
    top: -99999px !important;
}

/*
 * Hide Google's injected translation UI.
 */
.skiptranslate {
    display: none !important;
}

.goog-te-banner-frame {
    display: none !important;
}

.goog-te-gadget {
    display: none !important;
}

body {
    top: 0 !important;
}


/*
|--------------------------------------------------------------------------
| Language switcher
|--------------------------------------------------------------------------
*/

#mx-lang-switcher.mx-lang-switcher {

    position: fixed !important;

    left: 22px !important;
    bottom: 22px !important;

    z-index: 2147483000 !important;

    min-width: 142px !important;
    height: 52px !important;

    display: flex;

    align-items: center;

    box-sizing: border-box !important;

    padding: 7px 12px 7px 9px !important;

    border: 1px solid rgba(255, 255, 255, 0.28) !important;

    border-radius: 16px !important;

    /*
     * More transparent so content behind it
     * remains slightly visible.
     */
    background: rgba(4, 48, 39, 0.68) !important;

    /*
     * Glass effect.
     */
    backdrop-filter: blur(9px) saturate(130%);

    -webkit-backdrop-filter: blur(9px) saturate(130%);

    box-shadow:
        0 7px 24px rgba(0, 0, 0, 0.16),
        inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;

    font-family:
        Arial,
        Helvetica,
        sans-serif !important;

    transition:
        transform 0.2s ease,
        background 0.2s ease,
        box-shadow 0.2s ease !important;
}


/*
|--------------------------------------------------------------------------
| Hover
|--------------------------------------------------------------------------
*/

#mx-lang-switcher.mx-lang-switcher:hover {

    transform: translateY(-2px) !important;

    background:
        rgba(4, 48, 39, 0.78) !important;

    box-shadow:
        0 10px 28px rgba(0, 0, 0, 0.20),
        inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
}


/*
|--------------------------------------------------------------------------
| Globe
|--------------------------------------------------------------------------
*/

#mx-lang-switcher .mx-lang-icon {

    width: 34px !important;
    height: 34px !important;

    min-width: 34px !important;

    display: flex !important;

    align-items: center !important;
    justify-content: center !important;

    box-sizing: border-box !important;

    border-radius: 11px !important;

    color: #ffffff !important;

    background:
        rgba(255, 255, 255, 0.10) !important;

    border:
        1px solid rgba(255, 255, 255, 0.15) !important;
}

#mx-lang-switcher .mx-lang-icon svg {

    width: 19px !important;
    height: 19px !important;

    display: block !important;

    color: #ffffff !important;
}


/*
|--------------------------------------------------------------------------
| Text area
|--------------------------------------------------------------------------
*/

#mx-lang-switcher .mx-lang-content {

    min-width: 0 !important;

    flex: 1 1 auto !important;

    display: flex !important;

    flex-direction: column !important;

    justify-content: center !important;

    margin-left: 9px !important;

    padding: 0 !important;
}


/*
|--------------------------------------------------------------------------
| Label
|--------------------------------------------------------------------------
*/

#mx-lang-switcher .mx-lang-label {

    display: block !important;

    margin: 0 0 1px 0 !important;
    padding: 0 !important;

    color:
        rgba(255, 255, 255, 0.58) !important;

    font-size: 8px !important;

    line-height: 10px !important;

    font-weight: 500 !important;

    letter-spacing: 0.5px !important;

    text-transform: uppercase !important;
}


/*
|--------------------------------------------------------------------------
| Select
|--------------------------------------------------------------------------
*/

#mx-lang-switcher .mx-lang-select {

    width: 100% !important;

    min-width: 0 !important;

    height: 20px !important;

    margin: 0 !important;
    padding: 0 !important;

    border: 0 !important;
    outline: 0 !important;

    box-shadow: none !important;

    background: transparent !important;

    color: #ffffff !important;

    font-family:
        Arial,
        Helvetica,
        sans-serif !important;

    font-size: 13px !important;

    line-height: 20px !important;

    font-weight: 600 !important;

    cursor: pointer !important;

    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
}


/*
|--------------------------------------------------------------------------
| Dropdown options
|--------------------------------------------------------------------------
*/

#mx-lang-switcher .mx-lang-select option {

    background: #063d31 !important;

    color: #ffffff !important;

    font-size: 14px !important;
}


/*
|--------------------------------------------------------------------------
| Arrow
|--------------------------------------------------------------------------
*/

#mx-lang-switcher .mx-lang-arrow {

    width: 17px !important;
    height: 17px !important;

    min-width: 17px !important;

    display: flex !important;

    align-items: center !important;
    justify-content: center !important;

    margin-left: 5px !important;

    color:
        rgba(255, 255, 255, 0.72) !important;

    pointer-events: none !important;
}

#mx-lang-switcher .mx-lang-arrow svg {

    width: 15px !important;
    height: 15px !important;

    display: block !important;
}


/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 576px) {

    #mx-lang-switcher.mx-lang-switcher {

        left: 14px !important;
        bottom: 14px !important;

        min-width: 132px !important;

        height: 48px !important;

        padding:
            6px 10px 6px 7px !important;

        border-radius: 14px !important;
    }

    #mx-lang-switcher .mx-lang-icon {

        width: 31px !important;
        height: 31px !important;

        min-width: 31px !important;

        border-radius: 9px !important;
    }

    #mx-lang-switcher .mx-lang-icon svg {

        width: 17px !important;
        height: 17px !important;
    }

    #mx-lang-switcher .mx-lang-content {

        margin-left: 7px !important;
    }

    #mx-lang-switcher .mx-lang-select {

        font-size: 12px !important;
    }
}


/*
|--------------------------------------------------------------------------
| Very small screens
|--------------------------------------------------------------------------
*/

@media (max-width: 360px) {

    #mx-lang-switcher.mx-lang-switcher {

        left: 10px !important;
        bottom: 10px !important;

        min-width: 124px !important;
    }
}

</style>


<script>

(function () {

    'use strict';


    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    */

    const STORAGE_KEY =
        'mx-preferred-language';

    const RETRY_DELAY = 300;


    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const switcher =
        document.getElementById(
            'mx-lang-switcher'
        );

    const languageSelect =
        document.getElementById(
            'mx-lang-select'
        );


    /*
    |--------------------------------------------------------------------------
    | State
    |--------------------------------------------------------------------------
    */

    let languagesLoaded = false;

    let retryTimer = null;


    /*
    |--------------------------------------------------------------------------
    | Get Google's select
    |--------------------------------------------------------------------------
    */

    function getGoogleSelect() {

        return document.querySelector(
            '.goog-te-combo'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Remove Google translation cookies
    |--------------------------------------------------------------------------
    |
    | Google Translate stores the current translation
    | in the "googtrans" cookie.
    |
    | Clearing it is important when returning to English.
    |
    */

    function clearGoogleTranslateCookies() {

        const hostname =
            window.location.hostname;

        /*
         * Normal current-domain cookie.
         */
        document.cookie =
            'googtrans=;' +
            'expires=Thu, 01 Jan 1970 00:00:00 GMT;' +
            'path=/;';


        /*
         * Current hostname.
         */
        document.cookie =
            'googtrans=;' +
            'expires=Thu, 01 Jan 1970 00:00:00 GMT;' +
            'path=/;' +
            'domain=' +
            hostname +
            ';';


        /*
         * Parent domain.
         *
         * Example:
         *
         * www.example.com
         * → .example.com
         */
        const parts =
            hostname.split('.');

        if (parts.length >= 2) {

            const rootDomain =
                '.' +
                parts.slice(-2).join('.');

            document.cookie =
                'googtrans=;' +
                'expires=Thu, 01 Jan 1970 00:00:00 GMT;' +
                'path=/;' +
                'domain=' +
                rootDomain +
                ';';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Completely restore English
    |--------------------------------------------------------------------------
    */

    function restoreEnglish() {

        /*
         * Remove OUR saved preference.
         */
        localStorage.removeItem(
            STORAGE_KEY
        );


        /*
         * Remove Google's translation preference.
         */
        clearGoogleTranslateCookies();


        /*
         * Tell Google Translate to return
         * to the original language.
         */
        const googleSelect =
            getGoogleSelect();


        if (googleSelect) {

            /*
             * Google's original-language value
             * is normally empty.
             */
            googleSelect.value = '';


            googleSelect.dispatchEvent(
                new Event(
                    'change',
                    {
                        bubbles: true
                    }
                )
            );

        }


        /*
         * Keep our selector showing English.
         */
        languageSelect.value = 'en';


        /*
         * In some versions of Google Translate,
         * clearing the cookie + select does not
         * immediately restore already-translated
         * DOM text.
         *
         * Reloading after clearing the cookie gives
         * us a guaranteed clean English page.
         */
        setTimeout(
            function () {

                window.location.reload();

            },
            150
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Load Google languages
    |--------------------------------------------------------------------------
    */

    function loadLanguages() {

        const googleSelect =
            getGoogleSelect();


        /*
         * Google hasn't created its select yet.
         */
        if (!googleSelect) {

            retryTimer =
                setTimeout(
                    loadLanguages,
                    RETRY_DELAY
                );

            return;

        }


        /*
         * Wait until Google has populated
         * its actual language options.
         */
        if (
            googleSelect.options.length <= 1
        ) {

            retryTimer =
                setTimeout(
                    loadLanguages,
                    RETRY_DELAY
                );

            return;

        }


        /*
         * Read Google's languages.
         */
        const googleLanguages =
            Array.from(
                googleSelect.options
            )
            .map(
                function (option) {

                    return {

                        code:
                            option.value.trim(),

                        name:
                            (
                                option.textContent ||
                                ''
                            ).trim()

                    };

                }
            )
            .filter(
                function (language) {

                    return (
                        language.code &&
                        language.name &&
                        language.name
                            .toLowerCase() !==
                            'select language'
                    );

                }
            );


        /*
         * Keep waiting if languages
         * aren't available yet.
         */
        if (
            googleLanguages.length === 0
        ) {

            retryTimer =
                setTimeout(
                    loadLanguages,
                    RETRY_DELAY
                );

            return;

        }


        /*
         * English is the source language,
         * so add it ourselves.
         */
        const english = {

            code: 'en',

            name: 'English'

        };


        /*
         * Don't duplicate English.
         */
        const otherLanguages =
            googleLanguages.filter(
                function (language) {

                    return (
                        language.code
                            .toLowerCase() !==
                        'en'
                    );

                }
            );


        /*
         * English always comes first.
         */
        const languages = [
            english,
            ...otherLanguages
        ];


        /*
         * Populate our select.
         */
        languageSelect.innerHTML = '';


        languages.forEach(
            function (language) {

                const option =
                    document.createElement(
                        'option'
                    );

                option.value =
                    language.code;

                option.textContent =
                    language.name;

                languageSelect.appendChild(
                    option
                );

            }
        );


        languagesLoaded = true;


        /*
         * Now reveal the button.
         */
        switcher.style.display =
            'flex';


        /*
         * Apply browser/saved language.
         */
        applyInitialLanguage();

    }


    /*
    |--------------------------------------------------------------------------
    | Detect browser language
    |--------------------------------------------------------------------------
    */

    function detectBrowserLanguage() {

        const browserLanguage =
            (
                navigator.language ||
                'en'
            ).toLowerCase();


        const options =
            Array.from(
                languageSelect.options
            );


        /*
         * Exact match.
         */
        const exactMatch =
            options.find(
                function (option) {

                    return (
                        option.value
                            .toLowerCase() ===
                        browserLanguage
                    );

                }
            );


        if (exactMatch) {

            return exactMatch.value;

        }


        /*
         * Primary language.
         */
        const primaryLanguage =
            browserLanguage.split('-')[0];


        const primaryMatch =
            options.find(
                function (option) {

                    return (
                        option.value
                            .toLowerCase() ===
                        primaryLanguage
                    );

                }
            );


        /*
         * English fallback.
         */
        return primaryMatch
            ? primaryMatch.value
            : 'en';

    }


    /*
    |--------------------------------------------------------------------------
    | Translate page
    |--------------------------------------------------------------------------
    */

    function translatePage(language) {

        const googleSelect =
            getGoogleSelect();


        if (!googleSelect) {

            return;

        }


        /*
         * English is handled separately.
         */
        if (language === 'en') {

            restoreEnglish();

            return;

        }


        /*
         * Verify language exists.
         */
        const exists =
            Array.from(
                googleSelect.options
            )
            .some(
                function (option) {

                    return (
                        option.value ===
                        language
                    );

                }
            );


        if (!exists) {

            return;

        }


        /*
         * Tell Google Translate to translate.
         */
        googleSelect.value =
            language;


        googleSelect.dispatchEvent(
            new Event(
                'change',
                {
                    bubbles: true
                }
            )
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Apply initial language
    |--------------------------------------------------------------------------
    */

    function applyInitialLanguage() {

        if (!languagesLoaded) {

            return;

        }


        /*
         * Previously selected language.
         */
        const savedLanguage =
            localStorage.getItem(
                STORAGE_KEY
            );


        if (savedLanguage) {

            const exists =
                Array.from(
                    languageSelect.options
                )
                .some(
                    function (option) {

                        return (
                            option.value ===
                            savedLanguage
                        );

                    }
                );


            if (exists) {

                languageSelect.value =
                    savedLanguage;


                /*
                 * Don't translate if
                 * saved language is English.
                 */
                if (
                    savedLanguage !==
                    'en'
                ) {

                    translatePage(
                        savedLanguage
                    );

                }


                return;

            }

        }


        /*
         * No saved preference.
         *
         * Use browser language.
         */
        const browserLanguage =
            detectBrowserLanguage();


        languageSelect.value =
            browserLanguage;


        /*
         * English is already the
         * original page language.
         */
        if (
            browserLanguage ===
            'en'
        ) {

            return;

        }


        translatePage(
            browserLanguage
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Manual language selection
    |--------------------------------------------------------------------------
    */

    languageSelect.addEventListener(
        'change',
        function () {

            const language =
                languageSelect.value;


            /*
             * ENGLISH
             *
             * Remove saved preference and
             * completely restore original page.
             */
            if (language === 'en') {

                restoreEnglish();

                return;

            }


            /*
             * Save non-English preference.
             */
            localStorage.setItem(
                STORAGE_KEY,
                language
            );


            /*
             * Translate.
             */
            translatePage(
                language
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Google Translate callback
    |--------------------------------------------------------------------------
    */

    window.googleTranslateElementInit =
        function () {

            if (
                !window.google ||
                !window.google.translate ||
                !window.google.translate
                    .TranslateElement
            ) {

                return;

            }


            new window.google.translate
                .TranslateElement(
                    {

                        pageLanguage:
                            'en',

                        autoDisplay:
                            false

                    },

                    'google_translate_element'
                );


            /*
             * Wait for Google to populate
             * its language options.
             */
            loadLanguages();

        };


    /*
    |--------------------------------------------------------------------------
    | Load Google Translate
    |--------------------------------------------------------------------------
    */

    if (
        !document.getElementById(
            'mx-google-translate-script'
        )
    ) {

        const script =
            document.createElement(
                'script'
            );


        script.id =
            'mx-google-translate-script';


        script.src =
            'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';


        script.async = true;


        document.head.appendChild(
            script
        );

    }

})();

</script>