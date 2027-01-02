<x-layout>
    <x-slot:head>
        <link rel="stylesheet" href="{{ asset('css/englishdub.css') }}">
    </x-slot:head>
    <section id="info-top">
        <div class="video">
            <div class="video-wrap">
                <video src="{{ asset('videos/pantai2.webm') }}" id="js-video" autoplay loop muted playsinline
                    alt=""></video>
            </div>
            <canvas aria-hidden="true" class="canvas" id="js-canvas"></canvas>
            <div class="info-content">
                <img class="engdubleft" src="{{ asset("imgs/engdubleft.webp") }}" alt="">
                <h1>SUPPORT THE<br>OFFICIAL ENGLISH DUB!</h1>
                <img class="engdubright" src="{{ asset("imgs/engdubright.webp") }}" alt="">
            </div>
        </div>
    </section>
    <section id="english-dub">
        <div class="reusables english-wrap">
            <div class="first-tab">
                <div class="top-english-info">
                    <iframe src="https://www.youtube.com/embed/KxKA8qY0Shs?feature=oembed" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""
                        title="MAU MAKAN APA | Official Trailer"></iframe>
                </div>
                <div class="side-english-info">
                    <div class="first-info">
                        <div class="info-text">
                            <h3>ORGANIZED BY:</h1>
                                <h3><a href="https://www.awoominatirecords.com/">AWOOMINATI<br>RECORDS</a></h3>
                        </div>
                        <div class="info-image">
                            <img src="{{ asset("imgs/awoominatirecords.webp") }}" alt="">
                        </div>
                    </div>
                    <div class="second-info">
                        <div class="info-text">
                            <h3>CASTING BY:</h1>
                                <h3><a href="https://case.dog">CASE JACKAL<br>/ JP BAAS</a></h3>
                        </div>
                        <div class="info-image">
                            <img src="{{ asset("imgs/imageCase.webp") }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="reusables english-actors">
            <div class="actors-wrap">
                <h2 class="starring-text">STARRING:</h2>
                <div class="column-wrap">
                    <div class="first-column">
                        <a href="https://case.dog">
                            <h3>JP BAAS</h3>
                        </a>
                        <a href="https://linktr.ee/kyleehenke">
                            <h3>KYLEE HENKE</h3>
                        </a>
                        <a href="https://zachholzman.com/">
                            <h3>ZACH HOLZMAN</h3>
                        </a>
                        <a href="https://linktr.ee/kirabuckland">
                            <h3>KIRA BUCKLAND</h3>
                        </a>
                        <a href="https://x.com/ElEmGeeWun">
                            <h3>STUART A. HUTSON</h3>
                        </a>
                        <a href="https://bsky.app/profile/sonicmega.bsky.social">
                            <h3>SEAN CHIPLOCK</h3>
                        </a>
                        <a href="https://bsky.app/profile/spoonycatt.com">
                            <h3>LU WALL</h3>
                        </a>
                    </div>
                    <div class="second-column">
                        <a href="">
                            <h3>SIMON DAVISON</h3>
                        </a>
                        <a href="">
                            <h3>RED HUNT</h3>
                        </a>
                        <a href="https://boosty.to/neitony">
                            <h3>ANTHONY STEIGER</h3>
                        </a>
                        <a href="https://bsky.app/profile/girthwyrmjim.bsky.social">
                            <h3>NICK CARRY</h3>
                        </a>
                        <a href="https://kaiclavier.com/">
                            <h3>KAI CLAVIER</h3>
                        </a>
                        <a href="https://www.tamarafritz.com/">
                            <h3>TAMARA FRITZ</h3>
                        </a>
                        <h4>and more to come!</h4>
                    </div>
                </div>
            </div>
            <div class="donations-wrap">
                <div class="wrappy-wrap">
                    <a href="https://ko-fi.com/awoominatirecords"><button class="donations-button button-styling">Donate
                            for the
                            voices!</button></a>
                    <h3>
                        IF YOU ENJOY<br>WHAT YOU SEE!</h3>
                    <img src="{{ asset("imgs/xenobot 2.webp") }}" alt="">
                </div>
            </div>
        </div>
        <div class="reusables why-donate">
            <h3>WHY SHOULD WE DONATE?</h3>
            <div class="why-info">
                <div class="wrappy-wrap">
                    <p>Mau Makan Apa's English Dub is actively being organized & funded by Awoominati Records on their
                        own!</p>
                    <br>
                    <p>This project has a high level of production and effort, including the features of professional
                        voice
                        actors that are also heard in official dubs for projects like: The Amazing Digital Circus,
                        Jojo's
                        Bizarre Adventure and Genshin Impact.
                    </p>
                    <br>
                    <p>It's not really easy to manage it all, so if you enjoy the work by this team, please do consider
                        donating to them, as it would help them cover the costs and show them your precious appreciation
                        for
                        their passion & contribution to the series!</p>
                </div>
                <div class="wrappy-wrap why-image">
                    <img src="{{ asset("imgs/engdubright.webp") }}" alt="">
                </div>
            </div>
        </div>
    </section>
    <script src="{{ asset("js/canva.js") }}"></script>
</x-layout>