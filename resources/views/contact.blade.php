@extends('layouts.store')

@section('content')
<div class="contact-page">
    <div class="contact-info-strip">
        <div class="contact-col">
            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
            <div>
                <h3>Address</h3>
                <p>D-389, 1st floor,<br>sector-10, Noida,<br>PIN-201301</p>
            </div>
        </div>
        <div class="contact-col">
            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <div>
                <h3>Call Us</h3>
                <p>(+91) 9811104469</p>
            </div>
        </div>
        <div class="contact-col">
            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <div>
                <h3>Open</h3>
                <p>Monday - Saturday:<br>10:00 AM - 18:00 PM<br>Sunday: Closed</p>
            </div>
        </div>
        <div class="contact-col">
            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <div>
                <h3>Emails</h3>
                <p><a href="mailto:rsg.int.emb@gmail.com">rsg.int.emb@gmail.com</a></p>
            </div>
        </div>
    </div>
    
    <div class="contact-divider"></div>

    <div class="contact-form-section">
        <h2>Got Any Questions?</h2>
        <p class="subtitle">Use the form below to get in touch with the sales team</p>
        
        <form class="contact-form" action="#" method="POST">
            @csrf
            <div class="form-row">
                <input type="text" name="name" placeholder="Name">
                <input type="email" name="email" placeholder="Email *" required>
            </div>
            <input type="tel" name="phone" placeholder="Phone Number">
            <textarea name="message" placeholder="Message" rows="5" required></textarea>
            
            <div class="btn-wrap">
                <button type="submit" class="contact-submit-btn">Send <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-left:4px"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
            </div>
        </form>
        
        <p class="recaptcha-text">This site is protected by reCAPTCHA and the Google <a href="#">Privacy Policy</a> and <a href="#">Terms of Service</a> apply.</p>
    </div>
</div>
@endsection
