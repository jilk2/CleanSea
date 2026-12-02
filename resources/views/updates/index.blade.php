<x-layout title="Updates">
    <h1>UPDATES</h1>

    <form action="" method="GET" class="search-bar">
        <label for="search">Search updates:</label>
        <input
            type="search"
            id="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search..."
        >
        <button type="submit">Search</button>
    </form>

    <section class="articles-container">
        <article>
            <header>
                <img src="/images/mangrove-update.jpg" alt="Mangrove Restoration Project" />
                <h2>Mangrove Restoration Project Underway in the Philippines</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>
                We've reached an incredible milestone: 2.5 million kilograms of plastic removed from our oceans and coastlines.
                But this is only the beginning. Discover how we're working towards a cleaner ocean and what comes next in our mission.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>

        <article>
            <header>
                <img src="/images/bangkok-update.jpg" alt="Bangkok Update" />
                <h2>Bangkok Launches New Initiative to Fight River Plastic Pollution</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>
                For Sophie de Vries, working to protect our oceans is more than just a career. Growing up near the coast,
                she witnessed the effects of plastic pollution firsthand.
                Today, she's fighting to make sure future generations can experience the oceans the way she once did.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>

        <article>
            <header>
                <img src="/images/guatemala-update.jpg" alt="Guatemala Update" />
                <h2>Coastal Cleanup Project Begins in Guatemala</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>The city of Bangkok is taking a new step towards a cleaner ocean.
                Every year, large amounts of plastic waste end up in Bangkok's waterways, eventually flowing into the sea.
                The pollution threatens marine wildlife, damages coastal ecosystems and creates problems for local communities.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>

        <article>
            <header>
                <img src="/images/indonesia-update.jpg" alt="Indonesia Update" />
                <h2>CleanSea Removes Tons of Plastic from Indonesian Rivers</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>
                CleanSea has launched a large cleanup operation along polluted rivers in Indonesia.
                Local teams are using floating barriers to collect plastic waste before it reaches the ocean.
                The project aims to reduce marine pollution and protect nearby ecosystems.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>

        <article>
            <header>
                <img src="/images/guatemala-update.jpg" alt="Guatemala Update" />
                <h2>Coastal Cleanup Project Begins in Guatemala</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>CleanSea teams have started a major cleanup project along the coast of Guatemala.
                Volunteers are removing plastic waste from beaches and mangrove forests to protect wildlife and restore natural coastal habitats.
                Local communities are joining the effort to keep their coastlines clean.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>

        <article>
            <header>
                <img src="/images/mediterranean-update.jpg" alt="Mediterranean Update" />
                <h2>CleanSea Removes Abandoned Fishing Nets from the Mediterranean</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>
                CleanSea divers are working to remove abandoned fishing nets from vulnerable areas of the Mediterranean Sea.
                These ghost nets pose a serious threat to marine animals, which can become trapped in them.
                The operation focuses on restoring underwater habitats and protecting marine life.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>

        <article>
            <header>
                <img src="/images/philippines-update.jpg" alt="Philippines Update" />
                <h2>Mangrove Restoration Project Underway in the Philippines</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>
                CleanSea is cleaning polluted mangrove forests in the Philippines, where plastic waste accumulates between tree roots.
                Teams are removing rubbish to help restore these important ecosystems.
                Healthy mangroves provide shelter for marine species and help protect coastlines from erosion.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>

        <article>
            <header>
                <img src="/images/bangkok-update.jpg" alt="Bangkok Update" />
                <h2>New River Barriers Stop Plastic in Bangkok</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>CleanSea has installed new floating waste barriers in Bangkok to prevent plastic from flowing into the ocean.
                The barriers collect floating rubbish, which is then removed, sorted and recycled where possible.
                The initiative aims to reduce ocean pollution at its source.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>

        <article>
            <header>
                <img src="/images/south-africa-update.jpg" alt="South Africa Update" />
                <h2>CleanSea Restores Polluted Coastline in South Africa</h2>
                <time datetime="2026-11-18">18 November 2026</time>
            </header>

            <hr>

            <p>
                CleanSea has organized a large-scale cleanup along polluted coastlines in South Africa.
                Teams are collecting plastic packaging, bottles and abandoned fishing equipment washed ashore.
                The project aims to create cleaner beaches and improve habitats for seabirds and other marine wildlife.
            </p>
            <a href="/updatedetails" class="button">More details</a>
        </article>
    </section>
</x-layout>
