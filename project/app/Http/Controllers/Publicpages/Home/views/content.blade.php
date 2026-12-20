<?php $baseurl = BASEURL; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
          
          <meta charset="utf-8" />
          <title>Home | <?=PROJECTTITLE?></title>
          <meta name="csrf-token" content="{{ csrf_token() }}">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
          <meta content="Themesdesign" name="author" />
          <!-- App favicon -->
          <link rel="shortcut icon" href="<?=$baseurl?>public/plugins/assets/images/users/icon/LOGO_ROA.png">     
          <?= $headerPlugin ?>


</head>
<body>
  <header class="site-header">
    <a class="brand" href="#" aria-label="ROA Medical Clinic home">
      <span class="brand-mark" aria-hidden="true">
        <img src="<?=$baseurl?>public/plugins/assets/images/users/icon/LOGO_ROA.png" alt="">
      </span>
      <span>ROA <strong>Medical Clinic</strong></span>
    </a>
    <nav class="nav-links" aria-label="Main navigation">
      <a href="#features">Features</a>
      <a href="#about">About</a>
    </nav>
    <a class="login-link" href="#login" id="loginTop">Login <span aria-hidden="true">→</span></a>
  </header>
  
  <main>
    <section class="hero" id="about">
      <div class="hero-copy">
        <span class="eyebrow"><span class="eyebrow-dot"></span> Caring for your family's health</span>
        <h1>Your Child’s Health,<br /><span>One Click Away.</span></h1>
        <p>Manage appointments, stay updated, and keep your child's health information in one simple and convenient place.</p>
        <a class="primary-button" href="#login">Get Started <span aria-hidden="true">→</span></a>
      </div>
      <div class="hero-art" aria-label="ROA Medical Clinic logo illustration">
        <div class="art-glow"></div>
        <div class="logo-card">
          <div class="medical-logo">
            {{-- <div class="logo-ring"></div>
            <span class="cross-v"></span><span class="cross-h"></span>
            <span class="heart">♥</span> --}}
            <img src="<?=$baseurl?>public/plugins/assets/images/users/icon/LOGO_ROA.png" height="100" width="100" alt="">
          </div>
          <div class="logo-title">ROA</div>
          <div class="logo-subtitle">MEDICAL CLINIC</div>
        </div>
        <span class="floating-plus plus-one">+</span>
        <span class="floating-plus plus-two">+</span>
        <span class="floating-heart">♥</span>
      </div>
    </section>

    <section class="features" id="features">
      <div class="section-heading">
        <span class="eyebrow">Simple care, all in one place</span>
        <h2>Your clinic dashboard, built for families.</h2>
        <p>Everything you need to make managing clinic visits easier.</p>
      </div>
      <div class="feature-grid">
        <article class="feature-card">
          <div class="feature-icon blue">▣</div>
          <h3>Visit History</h3>
          <p>Keep track of past appointments and your child's health records.</p>
        </article>
        <article class="feature-card">
          <div class="feature-icon green">◷</div>
          <h3>Real-Time Availability</h3>
          <p>Find available doctors and choose a schedule that works for you.</p>
        </article>
        <article class="feature-card">
          <div class="feature-icon amber">♧</div>
          <h3>Secure &amp; Private</h3>
          <p>Your family's information is handled with care and privacy.</p>
        </article>
        <article class="feature-card">
          <div class="feature-icon pink">♡</div>
          <h3>Child-Centered Care</h3>
          <p>Manage your child's clinic needs from one convenient dashboard.</p>
        </article>
      </div>
    </section>

    <section class="cta">
      <div class="cta-icon">✦</div>
      <h2>Ready to Schedule?</h2>
      <p>Make your next clinic visit easier with ROA Medical Clinic.</p>
      <a class="cta-button" href="#login">Get Started <span aria-hidden="true">→</span></a>
    </section>
  </main>

  <footer>
    <a class="brand footer-brand" href="#">
      <span class="brand-mark small" aria-hidden="true">
         <img src="<?=$baseurl?>public/plugins/assets/images/users/icon/LOGO_ROA.png"  alt="">
      </span>
      <span>ROA <strong>Medical Clinic</strong></span>
    </a>
    <p>© <span id="year"></span> ROA Medical Clinic. All rights reserved.</p>
  </footer>

  <div class="modal-backdrop" id="login" aria-hidden="true">
    <section class="login-modal" role="dialog" aria-modal="true" aria-labelledby="loginTitle">
      <button class="close-modal" type="button" aria-label="Close dialog">×</button>

      <div id="loginPanel">
        <div class="login-symbol">
          <img src="<?=$baseurl?>public/plugins/assets/images/users/icon/LOGO_ROA.png" height="100" width="100" alt="">
        </div>
        <h2 id="loginTitle">Welcome Back!</h2>
        <p class="login-intro">Log in to access your clinic dashboard.</p>
        <form id="loginForm">
          <input type="hidden" name="isMobileApp" id="isMobileApp">
          <label for="loginEmail">Username</label>
          <input id="loginEmail" type="text" name="username" placeholder="Enter email or username" required />
          <label for="loginPassword">Password</label>
          <input id="loginPassword" type="password" name="password" placeholder="Enter your password" required />
          <button class="primary-button submit-button" type="submit">Log In <span>→</span></button>
        </form>
        <p class="switch-form">Don't have an account? <button type="button" id="showRegister">Create an account</button></p>
      </div>

      <div id="registerPanel" hidden>
        <div class="login-symbol">
          <img src="<?=$baseurl?>public/plugins/assets/images/users/icon/LOGO_ROA.png" height="100" width="100" alt="">
        </div>
        <h2 id="registerTitle">Create Account</h2>
        <p class="login-intro">Register to get started with ROA Medical Clinic.</p>
        <form id="registerForm">
          <div class="form-grid">
            <div class="form-field">
              <label for="firstName">First name <span class="required">*</span></label>
              <input id="firstName" name="first_name" type="text" placeholder="First name" autocomplete="given-name" required />
            </div>
            <div class="form-field">
              <label for="middleName">Middle name <span class="optional">(optional)</span></label>
              <input id="middleName" name="middle_name" type="text" placeholder="Middle name" autocomplete="additional-name" />
            </div>
            <div class="form-field">
              <label for="lastName">Last name <span class="required">*</span></label>
              <input id="lastName" name="last_name" type="text" placeholder="Last name" autocomplete="family-name" required />
            </div>
            <div class="form-field">
              <label for="Birthdate">Birthdate <span class="required">*</span></label>
              <input id="Birthdate" name="date_of_birth" type="date" placeholder="Birthdate" autocomplete="date_of_birth" required />
            </div>
            <div class="form-field">
              <label for="Sex">Sex <span class="required">*</span></label>
              <select name="sex" class="form-select" required>
                  <option value="">Select</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
              </select>
            </div>
            <div class="form-field">
              <label for="BloodType">Blood Type <span class="required">*</span></label>
            
              <select name="blood_type" class="form-select">
                  <option value="">Select blood type</option>
                  <option value="A+">A+</option>
                  <option value="A-">A-</option>
                  <option value="B+">B+</option>
                  <option value="B-">B-</option>
                  <option value="AB+">AB+</option>
                  <option value="AB-">AB-</option>
                  <option value="O+">O+</option>
                  <option value="O-">O-</option>
                  <option value="Unknown">Unknown</option>
              </select>
            </div>
            <div class="form-field">
              <label for="phoneNumber">Phone number <span class="required">*</span></label>
              <input id="phoneNumber" name="phone_number" type="tel" placeholder="09XXXXXXXXX" autocomplete="tel" inputmode="tel" pattern="09[0-9]{9}" title="Enter an 11-digit Philippine mobile number starting with 09." required />
            </div>
            <div class="form-field">
              <label for="registerEmail">Email <span class="optional">(optional)</span></label>
              <input id="registerEmail" name="email" type="email" placeholder="you@example.com" autocomplete="email" />
            </div>
            <div class="form-field full-width">
              <label for="username">Username <span class="required">*</span></label>
              <input id="username" name="username" type="text" placeholder="Choose a username" autocomplete="username" minlength="3" required />
            </div>
            <div class="form-field full-width">
              <label for="registerPassword">Password <span class="required">*</span></label>
              <input id="registerPassword" name="password" type="password" placeholder="Create a password" autocomplete="new-password" minlength="8" required />
              <span class="field-hint">Use at least 8 characters.</span>
            </div>
          </div>
          <button class="primary-button submit-button" type="submit">Create Account <span>→</span></button>
        </form>
        <p class="switch-form">Already have an account? <button type="button" id="showLogin">Log in</button></p>
      </div>
      <div id="otpPanel" hidden>
        <div class="login-symbol">✉</div>
        <h2 id="otpTitle">Verify Your Phone</h2>
        <p class="login-intro">We've sent a verification code to this mobile number:</p>
        <div class="otp-phone" id="otpPhoneDisplay">09XXXXXXXXX</div>
        <form id="otpForm">
          <label for="otpCode">OTP Code</label>
          <input id="otpPhoneValue" name="phone_number" type="hidden" required />
          <input id="otpCode" name="otp" type="text" inputmode="numeric"
            autocomplete="one-time-code" placeholder="Enter 4-digit OTP"
            pattern="[0-9]{4}" maxlength="4" minlength="4"
            title="Enter the 4-digit verification code." required />
          <button class="primary-button submit-button" type="submit">Verify OTP <span>→</span></button>
        </form>
        <p class="switch-form"><button type="button" id="backToRegister">Back to registration</button></p>
      </div>
    </section>
  </div>
<?php $baseurl = BASEURL; ?>

        <script>
            var baseUrl = "<?= $baseurl ?>";
        </script>
<?= $footerPlugin ?>
</body>
</html>
