@php
    $footerAbout = ! empty($siteSettings['site_tagline'])
        ? $siteSettings['site_tagline']
        : 'Sed Ut Perspiciatis Unde Omnis Iste Natus Error Sit Voluptatem Accusantium Doloremque Laudantium, Totam Rem Aperiam, Eaque Ipsa Quae Ab Illo Inventore Veritatis Et Quasi Architecto Beatae Vitae Dicta Sunt Explicabo.';

    $footerAddress = ! empty($siteSettings['contact_address'])
        ? $siteSettings['contact_address']
        : "Suite 1, 1/2 Castro Way,\nDerrimut, Melbourne, Victoria,\nAustralia 3026";

    $footerMapsUrl = ! empty($siteSettings['google_maps_url']) ? $siteSettings['google_maps_url'] : null;
    $footerPhone = ! empty($siteSettings['contact_phone']) ? $siteSettings['contact_phone'] : '+66 1300 N7 1300';
    $footerEmail = ! empty($siteSettings['contact_email']) ? $siteSettings['contact_email'] : 'Info@n7realestate.com.au';
    $footerCopyright = ! empty($siteSettings['copyright_text']) ? $siteSettings['copyright_text'] : '©N7 Real Estate Aus';

    $footerSocials = [
        ['label' => 'Instagram', 'key' => 'social_instagram'],
        ['label' => 'WhatsApp', 'key' => 'social_whatsapp'],
        ['label' => 'Youtube', 'key' => 'social_youtube'],
        ['label' => 'Linkedin', 'key' => 'social_linkedin'],
    ];
@endphp

@php
    $footerAbout = ! empty($siteSettings['site_tagline'])
        ? $siteSettings['site_tagline']
        : 'Sed Ut Perspiciatis Unde Omnis Iste Natus Error Sit Voluptatem Accusantium Doloremque Laudantium, Totam Rem Aperiam, Eaque Ipsa Quae Ab Illo Inventore Veritatis Et Quasi Architecto Beatae Vitae Dicta Sunt Explicabo.';

    $footerAddress = ! empty($siteSettings['contact_address'])
        ? $siteSettings['contact_address']
        : "Suite 1, 1/2 Castro Way,\nDerrimut, Melbourne, Victoria,\nAustralia 3026";

    $footerMapsUrl = ! empty($siteSettings['google_maps_url']) ? $siteSettings['google_maps_url'] : null;
    $footerPhone = ! empty($siteSettings['contact_phone']) ? $siteSettings['contact_phone'] : '+66 1300 N7 1300';
    $footerEmail = ! empty($siteSettings['contact_email']) ? $siteSettings['contact_email'] : 'Info@n7realestate.com.au';
    $footerCopyright = ! empty($siteSettings['copyright_text']) ? $siteSettings['copyright_text'] : '©N7 Real Estate Aus';

    $footerSocials = [
        ['label' => 'Instagram', 'key' => 'social_instagram'],
        ['label' => 'WhatsApp', 'key' => 'social_whatsapp'],
        ['label' => 'Youtube', 'key' => 'social_youtube'],
        ['label' => 'Linkedin', 'key' => 'social_linkedin'],
    ];
@endphp

<footer class="site-footer-wrapper">
    <div class="hero-outer">
        <div class="site-footer-card">
            <div class="container">
                <div class="row g-4 g-lg-5">
                    <!-- About N7 -->
                    <div class="col-md-6 col-lg-4">
                        <h3 class="footer-heading">About N7</h3>
                        <p class="footer-about-text">
                            {{ $footerAbout }}
                        </p>
                        <a href="#" class="btn-footer-schedule">Schedule A Visit</a>
                    </div>

                    <!-- Services -->
                    <div class="col-6 col-md-6 col-lg-2">
                        <h3 class="footer-heading">Services</h3>
                        <ul class="footer-links">
                            <li><a href="#">Buy Properties</a></li>
                            <li><a href="#">Rent Properties</a></li>
                            <li><a href="#">Sell Properties</a></li>
                            <li><a href="#">On Lease</a></li>
                            <li><a href="#">Appraisal</a></li>
                        </ul>
                    </div>

                    <!-- Support Center -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <h3 class="footer-heading">Support Center</h3>
                        <ul class="footer-links">
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms &amp; Conditions</a></li>
                            <li><a href="#">Disclaimer</a></li>
                            <li><a href="#">Help &amp; FAQ's</a></li>
                            <li><a href="#">Testimonials</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </div>

                    <!-- Contact Us -->
                    <div class="col-md-6 col-lg-3">
                        <h3 class="footer-heading">Contact Us</h3>

                        <div class="footer-contact-group">
                            <div class="footer-contact-label">/ Melbourne Office</div>
                            @if ($footerMapsUrl)
                                <a href="{{ $footerMapsUrl }}" target="_blank" rel="noopener" class="footer-contact-value">
                                    {!! nl2br(e($footerAddress)) !!}
                                </a>
                            @else
                                <p class="footer-contact-value">
                                    {!! nl2br(e($footerAddress)) !!}
                                </p>
                            @endif
                        </div>

                        <div class="footer-contact-group">
                            <div class="footer-contact-label">/ Phone</div>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerPhone) }}" class="footer-contact-value">{{ $footerPhone }}</a>
                        </div>

                        <div class="footer-contact-group mb-0">
                            <div class="footer-contact-label">/ Email</div>
                            <a href="mailto:{{ $footerEmail }}" class="footer-contact-value">{{ $footerEmail }}</a>
                        </div>
                    </div>
                </div>

                <!-- Footer Bottom -->
                <div class="footer-bottom">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-4">
                            <span class="footer-copyright">{{ $footerCopyright }}</span>
                        </div>
                        <div class="col-lg-8">
                            <div class="footer-socials">
                                @foreach ($footerSocials as $social)
                                    @php $url = ! empty($siteSettings[$social['key']]) ? $siteSettings[$social['key']] : '#'; @endphp
                                    <a href="{{ $url }}" @if ($url !== '#') target="_blank" rel="noopener" @endif>
                                        {{ $social['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
