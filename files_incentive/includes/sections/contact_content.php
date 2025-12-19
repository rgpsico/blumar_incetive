<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blumar Turismo - Contact</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>

        :root {
            --primary: #1e6b7f;
            --primary-dark: #0f4c5c;
            --accent: #d4af37;
            --dark: #1a1a1a;
            --dark-blue: #0f172a;
            --slate: #1e293b;
            --gray: #64748b;
            --light-gray: #f1f5f9;
            --white: #ffffff;
            --success: #059669;
            --error: #dc2626;
            --shadow: rgba(0, 0, 0, 0.1);
        }

  
        section#contact_section {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--slate) 50%, #334155 100%);
        }

        section#contact_section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(212,175,55,0.08) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(30,107,127,0.06) 0%, transparent 40%);
            pointer-events: none;
        }

        .contact_header {
            padding: 120px 24px 100px;
            text-align: center;
            color: var(--white);
            position: relative;
            z-index: 2;
        }

        .contact_header h2 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            margin: 0 0 24px;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .contact_header h2 span {
            display: block;
            font-size: 0.75em;
            font-weight: 400;
            opacity: 0.85;
            margin-top: 12px;
            color: var(--accent);
        }

        .contact_header p {
            font-size: clamp(1rem, 2vw, 1.15rem);
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.9;
            line-height: 1.8;
            font-weight: 300;
        }

        .contact_header strong {
            color: var(--accent);
            font-weight: 600;
        }

        .contact_container {
            max-width: 1300px;
            margin: -80px auto 120px;
            padding: 0 24px;
            position: relative;
            z-index: 10;
        }

        .contact_content {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 0;
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 
                0 20px 60px rgba(0,0,0,0.12),
                0 2px 8px rgba(0,0,0,0.04);
        }

        /* LADO ESQUERDO - INFO */
        .contact_info {
            background: linear-gradient(160deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 60px 45px;
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .contact_info::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(212,175,55,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        .contact_info::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 60%);
            border-radius: 50%;
        }

        .contact_info h3 {
            font-size: 2rem;
            margin-bottom: 16px;
            font-weight: 700;
            position: relative;
            z-index: 2;
            letter-spacing: -0.01em;
        }

        .contact_info > p {
            font-size: 0.95rem;
            opacity: 0.85;
            margin-bottom: 48px;
            line-height: 1.6;
            position: relative;
            z-index: 2;
        }

        .info_item {
            margin-bottom: 36px;
            display: flex;
            gap: 20px;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
            padding-left: 8px;
        }

        .info_item:hover {
            transform: translateX(8px);
        }

        .info_icon {
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,0.15);
            transition: all 0.3s ease;
        }

        .info_item:hover .info_icon {
            background: rgba(212,175,55,0.2);
            border-color: rgba(212,175,55,0.3);
            transform: scale(1.05);
        }

        .info_icon svg {
            width: 24px;
            height: 24px;
            fill: var(--white);
        }

        .info_item h4 {
            font-size: 1rem;
            margin-bottom: 6px;
            color: var(--accent);
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .info_item p {
            line-height: 1.7;
            opacity: 0.92;
            font-size: 0.94rem;
            font-weight: 300;
        }

        /* LADO DIREITO - FORM */
        .contact_form {
            background: var(--white);
            padding: 60px 55px;
        }

        .contact_form h3 {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 8px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .contact_form > p {
            color: var(--gray);
            margin-bottom: 40px;
            font-size: 1rem;
            font-weight: 300;
        }

        .form_group {
            margin-bottom: 24px;
        }

        .form_group label {
            display: block;
            margin-bottom: 10px;
            color: var(--dark);
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.01em;
        }

        .form_group input,
        .form_group textarea,
        .form_group select {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            background: var(--white);
            color: var(--dark);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Montserrat', sans-serif;
            font-weight: 400;
        }

        .form_group select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%231e6b7f' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            padding-right: 45px;
            cursor: pointer;
        }

        .form_group textarea {
            resize: vertical;
            min-height: 120px;
            line-height: 1.6;
        }

        .form_group input:focus,
        .form_group textarea:focus,
        .form_group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(30,107,127,0.08);
            background: #fafbfc;
        }

        .form_group input::placeholder,
        .form_group textarea::placeholder {
            color: #94a3b8;
            font-weight: 300;
        }

        .form_row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .submit_btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 18px 32px;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            font-family: 'Montserrat', sans-serif;
            margin-top: 12px;
        }

        .submit_btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit_btn:hover::before {
            left: 100%;
        }

        .submit_btn:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 16px 40px rgba(30,107,127,0.35);
        }

        .submit_btn:active:not(:disabled) {
            transform: translateY(-1px);
        }

        .submit_btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .success_message,
        .error_message {
            padding: 18px 24px;
            border-radius: 12px;
            margin-bottom: 24px;
            text-align: center;
            font-weight: 600;
            font-size: 0.95rem;
            display: none;
            animation: slideIn 0.4s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success_message {
            background: linear-gradient(135deg, var(--success) 0%, #047857 100%);
            color: white;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .error_message {
            background: linear-gradient(135deg, var(--error) 0%, #b91c1c 100%);
            color: white;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .form_error {
            color: var(--error);
            font-size: 0.85rem;
            margin-top: 6px;
            font-weight: 500;
            display: block;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .contact_content {
                grid-template-columns: 1fr;
            }

            .contact_info {
                padding: 50px 40px;
            }

            .contact_form {
                padding: 50px 40px;
            }
        }

        @media (max-width: 768px) {
            .contact_header {
                padding: 100px 20px 80px;
            }

            .contact_container {
                margin-top: -60px;
                margin-bottom: 80px;
            }

            .form_row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .contact_info,
            .contact_form {
                padding: 40px 30px;
            }

            .contact_info h3,
            .contact_form h3 {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 480px) {
            .contact_content {
                border-radius: 16px;
            }

            .info_item {
                flex-direction: column;
                align-items: flex-start;
            }

            .info_icon {
                width: 48px;
                height: 48px;
            }
        }
        .contact_header h2{
            font-size: 2.5rem;
            color: var(--white);
        }
           .contact_header p{
            font-size: 0.9rem;
            color: var(--white);
            width:100%;
        }
    </style>
</head>
<body>
    <section id="contact_section">
        <div class="contact_header">
            <h2>DMC & INCOMING TOUR OPERATOR
                <span>40 years in business...</span>
            </h2>
            <p>with over <strong>40 years of business</strong> experience, designing and operating customized programs. Highly personalized services that encompass the main attractions in Brazil as well as the more unique needs of travelers who wish to visit lesser known areas of the country.</p>
        </div>

        <div class="contact_container">
            <div class="contact_content">
                <!-- Informações -->
                <div class="contact_info">
                    <h3>Get in Touch</h3>
                    <p>We're here to help you create unforgettable Brazilian experiences.</p>
                    
                    <div class="info_item">
                        <div class="info_icon">
                            <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        </div>
                        <div>
                            <h4>Company</h4>
                            <p><strong>Blumar Turismo</strong></p>
                        </div>
                    </div>

                    <div class="info_item">
                        <div class="info_icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        </div>
                        <div>
                            <h4>Address</h4>
                            <p>Rua Siqueira Campos, 43 - cob 2<br>Copacabana - Rio de Janeiro - RJ<br>Brazil - CEP: 22031-901</p>
                        </div>
                    </div>

                    <div class="info_item">
                        <div class="info_icon">
                            <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                        </div>
                        <div>
                            <h4>Phone</h4>
                            <p>+55 21 2142-9300</p>
                        </div>
                    </div>

                    <div class="info_item">
                        <div class="info_icon">
                            <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                        </div>
                        <div>
                            <h4>Business Hours</h4>
                            <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 1:00 PM</p>
                        </div>
                    </div>
                </div>

                <!-- Formulário -->
                <div class="contact_form">
                    <h3>Send us a Message</h3>
                    <p>Fill out the form below and we'll get back to you as soon as possible.</p>

                    <div class="success_message" id="successMessage">
                        ✓ Thank you! Your message has been sent successfully. We will contact you shortly.
                    </div>
                    <div class="error_message" id="errorMessage"></div>

                    <form id="contactForm" novalidate>
                <div class="form_row">
                    <div class="form_group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" 
                            id="full_name" 
                            name="full_name" 
                            placeholder="Ex: João Silva" 
                            required>
                    </div>
                    <div class="form_group">
                        <label for="company">Company / Agency / Supplier</label>
                        <input type="text" 
                            id="company" 
                            name="company" 
                            placeholder="Ex: Travel Experts Ltda">
                    </div>
                </div>

                <div class="form_row">
                    <div class="form_group">
                        <label for="position">Position / Role *</label>
                        <input type="text" 
                            id="position" 
                            name="position" 
                            placeholder="Ex: Travel Agent, Product Manager, CEO..." 
                            required>
                    </div>
                    <div class="form_group">
                        <label for="corporate_email">Corporate Email *</label>
                        <input type="email" 
                            id="corporate_email" 
                            name="corporate_email" 
                            placeholder="nome@suaempresa.com" 
                            required>
                    </div>
                </div>

                <div class="form_row">
                    <div class="form_group">
                        <label for="phone">Phone or WhatsApp *</label>
                        <input type="tel" 
                            id="phone" 
                            name="phone" 
                            placeholder="+55 11 98765-4321" 
                            required>
                    </div>
                    <div class="form_group">
                        <label for="inquiry_type">Type of Inquiry *</label>
                        <select id="inquiry_type" 
                                name="inquiry_type" 
                                data-placeholder="Select an option" 
                                required>
                            <option value="" selected disabled>Select an option</option>
                            <option>Request a quotation</option>
                            <option>Check availability</option>
                            <option>Commercial partnership</option>
                            <option>Groups</option>
                            <option>Incentives & Events (MICE)</option>
                            <option>FIT Bookings</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>

                <div class="form_row">
                    <div class="form_group">
                        <label for="travel_segment">Travel Segment of Interest (optional)</label>
                        <select id="travel_segment" 
                                name="travel_segment" 
                                data-placeholder="Select if applicable">
                            <option value="" selected>Select if applicable</option>
                            <option>Leisure FIT</option>
                            <option>Group Series</option>
                            <option>Luxury Travel</option>
                            <option>MICE / Incentives</option>
                            <option>Adventure</option>
                            <option>Tailor-made</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="form_group">
                        <label for="contact_method">Preferred Contact Method *</label>
                        <select id="contact_method" 
                                name="contact_method" 
                                data-placeholder="How should we contact you?" 
                                required>
                            <option value="" selected disabled>How should we contact you?</option>
                            <option>Email</option>
                            <option>WhatsApp</option>
                            <option>Phone</option>
                        </select>
                    </div>
                </div>

                <div class="form_row">
                    <div class="form_group">
                        <label for="contact_time">Best Time to Contact You *</label>
                        <select id="contact_time" 
                                name="contact_time" 
                                data-placeholder="When can we call you?" 
                                required>
                            <option value="" selected disabled>When can we call you?</option>
                            <option>Morning</option>
                            <option>Afternoon</option>
                            <option>No preference</option>
                        </select>
                    </div>
                    <div class="form_group">
                        <label for="hear_about">How Did You Hear About Blumar DMC? *</label>
                        <select id="hear_about" 
                                name="hear_about" 
                                data-placeholder="Choose an option" 
                                required>
                            <option value="" selected disabled>Choose an option</option>
                            <option>Referral</option>
                            <option>Trade shows & industry events</option>
                            <option>Social media</option>
                            <option>Website</option>
                            <option>Sales representative</option>
                            <option>Other</option>
                        </select>
                    </div>
                        <div id="errorMessage" style="display:none;" class="error-msg"></div>
                </div>

                <div class="form_group">
                    <label for="message">Message *</label>
                    <textarea id="message" 
                            name="message" 
                            rows="5" 
                            placeholder="Tell us everything: travel dates, number of passengers, destinations of interest, budget, special requests..." 
                            required></textarea>
                                <div id="errorMessage" style="display:none;" class="error-msg"></div>
                </div>

                <button type="submit" class="submit_btn" id="submit_btn">
                    <span class="btn-text">Send Message</span>
                    <span class="btn-loading" style="display:none;">Sending...</span>
                </button>

                <!-- Mensagens de feedback -->
                <div id="successMessage" style="display:none;" class="success-msg"></div>
            
            </form>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script>
$(document).ready(function() {

    // Função para limpar erros anteriores
    function clearErrors() {
        $('.form_group').removeClass('has-error');
        $('.form_error').remove();
    }

    // Função para mostrar erro abaixo do campo
    function showError(fieldId, message) {
        const $group = $('#' + fieldId).closest('.form_group');
        $group.addClass('has-error');
        $group.append(`<span class="form_error">${message}</span>`);
    }

    // Evento de clique no botão
    $(document).on("click", "#submit_btn", function(e) {
        e.preventDefault();

        clearErrors(); // limpa erros antigos

        const $btn         = $("#submit_btn");
        const $btnText     = $btn.find(".btn-text");
        const $btnLoading  = $btn.find(".btn-loading");
        const $successMsg  = $("#successMessage");
        const $errorMsg    = $("#errorMessage");

        $successMsg.hide();
        $errorMsg.hide().text('');

        $btn.prop("disabled", true);
        $btnText.hide();
        $btnLoading.show();

        // === DADOS DO FORMULÁRIO ===
        const formData = {
            full_name:       $("#full_name").val().trim(),
            company:         $("#company").val().trim(),
            position:        $("#position").val().trim(),
            corporate_email: $("#corporate_email").val().trim(),
            phone:           $("#phone").val().trim(),
            inquiry_type:    $("#inquiry_type").val(), // agora usamos .val() para pegar o valor real
            travel_segment:  $("#travel_segment").val() || "",
            contact_method:  $("#contact_method").val(),
            contact_time:    $("#contact_time").val(),
            hear_about:      $("#hear_about").val(),
            message:         $("#message").val().trim()
        };

        let hasError = false;

        // Validações com erro individual por campo
        if (!formData.full_name) {
            showError('full_name', 'Full name is required.');
            hasError = true;
        }

        if (!formData.corporate_email) {
            showError('corporate_email', 'Corporate email is required.');
            hasError = true;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.corporate_email)) {
            showError('corporate_email', 'Please enter a valid email address.');
            hasError = true;
        }

        if (!formData.phone) {
            showError('phone', 'Phone or WhatsApp is required.');
            hasError = true;
        } else {
            const onlyNumbers = formData.phone.replace(/\D/g, '');
            if (onlyNumbers.length < 10) {
                showError('phone', 'Enter a valid phone number with at least 10 digits.');
                hasError = true;
            }
        }

        if (!formData.position) {
            showError('position', 'Position/role is required.');
            hasError = true;
        }

        if (!formData.message) {
            showError('message', 'Message is required.');
            hasError = true;
        } else if (formData.message.length < 10) {
            showError('message', 'Message must be at least 10 characters.');
            hasError = true;
        }

        // Validação dos selects obrigatórios
        if (!formData.inquiry_type) {
            showError('inquiry_type', 'Select the type of inquiry.');
            hasError = true;
        }
        if (!formData.contact_method) {
            showError('contact_method', 'Select your preferred contact method.');
            hasError = true;
        }
        if (!formData.contact_time) {
            showError('contact_time', 'Select the best time for contact.');
            hasError = true;
        }
        if (!formData.hear_about) {
            showError('hear_about', 'Select how you heard about us.');
            hasError = true;
        }

        // Se tiver erro → interrompe envio
        if (hasError) {
            $btn.prop("disabled", false);
            $btnText.show();
            $btnLoading.hide();
            return;
        }

        // === MONTA O E-MAIL HTML ===
    
   const buildMessage = (data) => `
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message - Blumar Turismo</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f5f5f5;">
        <tr>
            <td style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 650px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                    
                    <!-- Header com Logo -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1e6b7f 0%, #0f4c5c 100%); padding: 40px 30px; text-align: center;">
                            <img src="https://www.blumar.com.br/files_incentive/img/logo_blumar.png" alt="Blumar Turismo" style="max-width: 200px; height: auto; margin-bottom: 20px;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: 700; letter-spacing: -0.5px;">New Contact Message</h1>
                            <p style="margin: 10px 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Website Contact Form Submission</p>
                        </td>
                    </tr>

                    <!-- Badge de Prioridade -->
                    <tr>
                        <td style="padding: 0 30px;">
                            <div style="margin-top: -20px; text-align: center;">
                                <span style="display: inline-block; background: #d4af37; color: #ffffff; padding: 8px 20px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(212,175,55,0.3);">
                                    ${data.inquiry_type || "New Inquiry"}
                                </span>
                            </div>
                        </td>
                    </tr>

                    <!-- Informações do Cliente -->
                    <tr>
                        <td style="padding: 30px 30px 20px;">
                            <h2 style="margin: 0 0 25px; color: #1a1a1a; font-size: 20px; font-weight: 700; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px;">
                                👤 Client Information
                            </h2>
                            
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Full Name</td>
                                                <td style="color: #1a1a1a; font-size: 15px; font-weight: 600;">${data.full_name || "Not provided"}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Company / Agency</td>
                                                <td style="color: #1a1a1a; font-size: 15px;">${data.company || "Not provided"}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Position / Role</td>
                                                <td style="color: #1a1a1a; font-size: 15px;">${data.position || "Not provided"}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Email</td>
                                                <td style="color: #1e6b7f; font-size: 15px; font-weight: 600;">
                                                    <a href="mailto:${data.corporate_email}" style="color: #1e6b7f; text-decoration: none;">${data.corporate_email || "Not provided"}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Phone / WhatsApp</td>
                                                <td style="color: #1a1a1a; font-size: 15px;">${data.phone || "Not provided"}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Detalhes do Contato -->
                    <tr>
                        <td style="padding: 20px 30px;">
                            <h2 style="margin: 0 0 25px; color: #1a1a1a; font-size: 20px; font-weight: 700; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px;">
                                📋 Contact Details
                            </h2>
                            
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Travel Segment</td>
                                                <td style="color: #1a1a1a; font-size: 15px;">${data.travel_segment || "Not specified"}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Preferred Contact</td>
                                                <td style="color: #1a1a1a; font-size: 15px;">
                                                    <span style="display: inline-block; background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 12px; font-size: 13px; font-weight: 600;">
                                                        ${data.contact_method || "Not provided"}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Best Time</td>
                                                <td style="color: #1a1a1a; font-size: 15px;">${data.contact_time || "Not provided"}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="width: 40%; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Source</td>
                                                <td style="color: #1a1a1a; font-size: 15px;">${data.hear_about || "Not provided"}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Mensagem -->
                    <tr>
                        <td style="padding: 20px 30px 40px;">
                            <h2 style="margin: 0 0 20px; color: #1a1a1a; font-size: 20px; font-weight: 700; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px;">
                                💬 Message
                            </h2>
                            <div style="background: #f8fafc; border-left: 4px solid #1e6b7f; padding: 20px; border-radius: 8px; color: #334155; font-size: 15px; line-height: 1.7;">
                                ${(data.message || "No message provided").replace(/\n/g, "<br>")}
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background: #0f172a; padding: 30px; text-align: center;">
                            <p style="margin: 0 0 15px; color: rgba(255,255,255,0.7); font-size: 13px;">
                                This message was sent via the Blumar Turismo contact form
                            </p>
                            <p style="margin: 0 0 5px; color: rgba(255,255,255,0.9); font-size: 14px; font-weight: 600;">
                                Blumar Turismo - DMC & Incoming Tour Operator
                            </p>
                            <p style="margin: 0 0 15px; color: rgba(255,255,255,0.7); font-size: 12px;">
                                Rua Siqueira Campos, 43 - Copacabana - Rio de Janeiro - RJ
                            </p>
                            <p style="margin: 0; color: rgba(255,255,255,0.7); font-size: 12px;">
                                📞 +55 21 2142-9300 | 
                                <a href="https://www.blumar.com.br" style="color: #d4af37; text-decoration: none;">www.blumar.com.br</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
        `;

        const htmlMessage = buildMessage(formData);

        // === ENVIO VIA AJAX ===
        $.ajax({
            url: "https://www.blumar.com.br/client_area_2021/api/enviar_email.php",
            method: "POST",
            dataType: "json",
            cache: false,
            data: {
                to: "contato@blumar.com.br",
                subject: `Website Contact: ${$("#inquiry_type option:selected").text() || "General contact"}`,
                message: htmlMessage,
                from_name: formData.full_name,
                reply_to: formData.corporate_email
            }
        })
        .done(function(result) {
            if (result && result.success) {
                $successMsg.show();
                $("#contactForm")[0].reset();
                clearErrors();
            } else {
                $errorMsg.text("Error sending message. Please try again.").show();
            }
        })
        .fail(function() {
            $errorMsg.text("Connection error. Check your internet and try again.").show();
        })
        .always(function() {
            $btn.prop("disabled", false);
            $btnText.show();
            $btnLoading.hide();
        });
    });

    // Remove erro quando o usuário começar a digitar/selecionar
    $('#contactForm input, #contactForm textarea, #contactForm select').on('input change', function() {
        $(this).closest('.form_group').removeClass('has-error').find('.form_error').remove();
    });
});
</script>


<!-- Estilo dos erros (opcional) -->
<style>
.form_group.has-error input,
.form_group.has-error textarea,
.form_group.has-error select {
    border-color: var(--error) !important;
    box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
}

.form_error {
    color: var(--error);
    font-size: 0.875rem;
    font-weight: 500;
    margin-top: 8px;
    display: block;
    animation: slideIn 0.3s ease;
}
</style>
</body>
</html>
