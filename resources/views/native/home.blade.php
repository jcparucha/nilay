<column ref="welcome-screen" fill center class="safe-area bg-theme-background px-6 py-6">
    <column ref="welcome-card" class="bg-theme-surface w-full rounded-2xl p-10 shadow-md">
        <row ref="nativephp-logo-container" class="mb-6 w-full justify-center">
            <image
                ref="nativephp-logo"
                src="{{ public_path('images/nativephp-logo.png') }}"
                alt="NativePHP"
                class="h-16 w-16 object-contain"
            />
        </row>

        <text font="accent" ref="welcome-title" class="text-theme-on-surface text-center text-xl font-bold">
            NativePHP Starter Kit
        </text>
        <text font="lobster" ref="welcome-subtitle" class="text-theme-on-surface-variant mt-2 mb-8 text-center">
            Your app is ready.
        </text>

        <column class="w-full gap-3">
            <row
                ref="docs-link"
                a11y-label="Read the Docs"
                a11y-hint="Opens the documentation in an in-app browser"
                class="border-theme-outline bg-theme-surface-variant w-full items-center gap-3 rounded-lg border px-4 py-[14]"
                @press="openDocs"
            >
                <icon name="book.pages" class="text-theme-on-surface" :size="20" />
                <text class="text-theme-on-surface flex-1 text-sm font-normal"> Read the Docs </text>
                <icon name="arrow.up.right" class="text-theme-on-surface opacity-50" :size="16" />
            </row>

            <row
                ref="community-link"
                a11y-label="Join the Community"
                a11y-hint="Opens the Discord invite in your browser"
                class="border-theme-outline bg-theme-surface-variant w-full items-center gap-3 rounded-lg border px-4 py-[14]"
                @press="openDiscord"
            >
                <icon name="person.3" class="text-theme-on-surface" :size="20" />
                <text class="text-theme-on-surface flex-1 text-sm font-normal"> Join the Community </text>
                <icon name="arrow.up.right" class="text-theme-on-surface opacity-50" :size="16" />
            </row>

            <row
                ref="github-link"
                a11y-label="Explore on GitHub"
                a11y-hint="Opens the GitHub organization in your browser"
                class="border-theme-outline bg-theme-surface-variant w-full items-center gap-3 rounded-lg border px-4 py-[14]"
                @press="openGitHub"
            >
                <icon name="chevron.left.forwardslash.chevron.right" class="text-theme-on-surface" :size="20" />
                <text class="text-theme-on-surface flex-1 text-sm font-normal"> Explore on GitHub </text>
                <icon name="arrow.up.right" class="text-theme-on-surface opacity-50" :size="16" />
            </row>
        </column>

        <divider class="border-theme-outline my-6 w-full" />

        <column ref="welcome-footer" class="w-full items-center gap-1">
            <text font="lobster" class="text-theme-on-surface-variant w-full text-center">
                Built on NativePHP · Made by Bifrost
            </text>
            <text font="lobster" class="text-theme-on-surface-variant w-full text-center"> Powered by Laravel </text>
        </column>
    </column>
</column>
