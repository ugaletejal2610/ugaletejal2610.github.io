<?php
$pageTitle = 'Institute Management Portal | Tejal Ugale Projects';
$pageDescription = 'Institute Management Portal project by Tejal Ugale, featuring institute registration, role-based dashboards, student and fee management, academic notes, and institute-wise data isolation.';
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
<style>
html{scroll-behavior:smooth;scroll-padding-top:90px}body{overflow-x:hidden}
    .page-glow{position:absolute;z-index:-1;top:0;left:0;right:0;height:720px;pointer-events:none;background:radial-gradient(ellipse at 80% 18%,rgba(191,219,254,.6),transparent 36%),radial-gradient(ellipse at 8% 42%,rgba(224,242,254,.65),transparent 34%)}
    .brand-mark{display:flex;width:38px;height:38px;align-items:center;justify-content:center;border-radius:13px;background:linear-gradient(135deg,#2563eb,#38bdf8);color:#fff;font:800 13px Manrope,sans-serif;box-shadow:0 8px 20px #2563eb38}
    .gradient-text{background:linear-gradient(100deg,#2563eb 10%,#0891b2 85%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
    .button-primary,.button-secondary{display:inline-flex;align-items:center;justify-content:center;gap:9px;border-radius:12px;padding:13px 19px;font-size:14px;font-weight:700;transition:.25s}
    .button-primary{color:#fff;background:linear-gradient(135deg,#2563eb,#3478f6);box-shadow:0 10px 25px #2563eb33}.button-primary:hover{transform:translateY(-2px);box-shadow:0 14px 30px #2563eb47}
    .button-secondary{border:1px solid #dbe5f3;color:#18345c;background:#ffffffd9}.button-secondary:hover{transform:translateY(-2px);border-color:#93c5fd;background:#eff6ff}
    .status-dot{width:8px;height:8px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 4px #dcfce7}
    .section-wrap{max-width:1152px;margin:auto;padding:76px 20px}.section-kicker{margin-bottom:14px;color:#2563eb;font-size:12px;font-weight:800;letter-spacing:.2em;text-transform:uppercase}
    .section-title{max-width:760px;color:#10213d;font:800 clamp(30px,4vw,43px)/1.18 Manrope,sans-serif;letter-spacing:-.04em}
    .section-intro{max-width:650px;color:#64748b;line-height:1.8}.section-heading-row{display:flex;align-items:flex-end;justify-content:space-between;gap:28px}
    .hero-card,.feature-card,.module-card,.role-card,.tech-card{border:1px solid #e3ecf8;background:linear-gradient(150deg,#fff,#fbfdff);box-shadow:0 12px 35px #1e40af0a}
    .hero-card{border-radius:25px;padding:25px}.feature-card{border-radius:18px;padding:20px}.feature-number{display:flex;width:37px;height:37px;align-items:center;justify-content:center;border-radius:11px;background:#eff6ff;color:#2563eb;font-size:12px;font-weight:800}
    .module-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:32px}
    .module-card{display:flex;flex-direction:column;border-radius:20px;padding:22px;transition:transform .25s,box-shadow .25s,border-color .25s}
    .module-card:hover{transform:translateY(-5px);border-color:#bfdbfe;box-shadow:0 18px 45px #1e40af17}
    .module-top{display:flex;align-items:center;justify-content:space-between}.module-number{color:#94a3b8;font:800 12px Manrope,sans-serif;letter-spacing:.12em}
    .module-icon{display:flex;width:48px;height:48px;align-items:center;justify-content:center;border:1px solid #dbeafe;border-radius:14px;background:linear-gradient(145deg,#eff6ff,#f8fbff);color:#2563eb;flex-shrink:0}
    .module-icon svg{width:23px;height:23px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}.module-icon .fi{font-size:22px;line-height:1;color:currentColor}
    .module-card h3{margin-top:19px;color:#10213d;font:800 18px Manrope,sans-serif;letter-spacing:-.02em}.module-card p{margin-top:9px;color:#64748b;font-size:13px;line-height:1.8}
    .module-card ul{margin-top:13px;padding-left:17px;color:#52647f;font-size:12px;line-height:1.9;list-style:disc}
    .module-benefits{display:flex;flex-wrap:wrap;gap:6px;margin-top:17px;padding-top:15px;border-top:1px solid #edf2f9}.module-benefits span{border-radius:7px;background:#f1f5f9;padding:5px 8px;color:#52647f;font-size:10px;font-weight:700}
    .workflow-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-top:30px}.workflow-card{border:1px solid #dbeafe;border-radius:18px;background:#fff;padding:20px}
    .workflow-card .step{display:flex;width:34px;height:34px;align-items:center;justify-content:center;border-radius:10px;background:#eff6ff;color:#2563eb;font-size:12px;font-weight:800}
    .workflow-card h3{margin-top:16px;color:#10213d;font-weight:800}.workflow-card p{margin-top:7px;color:#64748b;font-size:13px;line-height:1.75}
    .roles-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:28px}.role-card,.tech-card{border-radius:17px;padding:20px}.role-card h3,.tech-card h3{color:#10213d;font-weight:800}.role-card p,.tech-card p{margin-top:7px;color:#64748b;font-size:13px;line-height:1.75}
    .cta-panel{position:relative;overflow:hidden;border-radius:28px;background:linear-gradient(120deg,#153c86,#2563eb 55%,#0e7490);padding:42px;box-shadow:0 24px 55px #2563eb33}.cta-orb{position:absolute;top:-100px;right:-60px;width:300px;height:300px;border:1px solid #ffffff2e;border-radius:50%;box-shadow:0 0 0 35px #ffffff0a,0 0 0 75px #ffffff08}
    .tech-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:26px}.tech-card{display:flex;gap:14px;align-items:center}.tech-icon{display:flex;width:43px;height:43px;flex-shrink:0;align-items:center;justify-content:center;border-radius:13px;background:#eff6ff;color:#2563eb;font-size:20px}
    .nav-link{color:#64748b;font-size:14px;font-weight:600}.nav-link:hover{color:#2563eb}
    @media(max-width:900px){.module-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.workflow-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.section-heading-row{display:block}.section-intro{margin-top:15px}}
    @media(max-width:767px){.nav-links{position:absolute;top:72px;left:16px;right:16px;flex-direction:column;gap:0;border:1px solid #e2e8f0;border-radius:18px;background:#fffffff7;padding:10px;box-shadow:0 20px 45px #0f172a1f}.nav-links:not(.hidden){display:flex}.nav-link{padding:12px}.section-wrap{padding-top:56px;padding-bottom:56px}.cta-panel{padding:30px 24px}}
    @media(max-width:520px){.module-grid,.workflow-grid,.roles-grid,.tech-grid{grid-template-columns:1fr}.section-title{font-size:31px}}
    @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;transition-duration:.01ms!important}[data-aos]{opacity:1!important;transform:none!important}}
    :focus-visible{outline:3px solid #60a5fa;outline-offset:3px}
</style>
<link rel="stylesheet" href="assets/css/premium.css">
<section id="top" class="mx-auto grid max-w-6xl items-center gap-10 px-5 pb-16 pt-36 md:grid-cols-[1.15fr_.85fr] md:pb-24 md:pt-44 lg:px-8">
  <div data-aos="fade-up">
    <div class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-4 py-2 text-sm font-semibold text-blue-700 shadow-sm"><span class="status-dot"></span> Multi-tenant · Role-based platform</div>
    <p class="mt-7 text-sm font-bold uppercase tracking-[.22em] text-blue-600">Project overview</p>
    <h1 class="mt-4 font-display text-4xl font-extrabold leading-[1.12] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">Run many institutes on <span class="gradient-text">one platform.</span></h1>
    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">A multi-tenant portal that lets many institutes run on one platform — each with its own onboarding, student and fee records, academic notes, and role-based dashboards, and its own isolated data.</p>
    <div class="mt-8 flex flex-wrap gap-3"><a href="#modules" class="button-primary">Explore modules <span><i class="fi fi-rr-arrow-small-down"></i></span></a><a href="#workflow" class="button-secondary">View workflow <span><i class="fi fi-rr-arrow-small-right ic-se"></i></span></a></div>
    <div class="mt-8 flex flex-wrap gap-2 text-xs font-bold text-slate-600"><span class="rounded-lg bg-white px-3 py-2 shadow-sm">Institute-specific URLs</span><span class="rounded-lg bg-white px-3 py-2 shadow-sm">Role-based access</span><span class="rounded-lg bg-white px-3 py-2 shadow-sm">Data isolation</span></div>
  </div>
  <div class="hero-card" data-aos="fade-left" data-aos-delay="120">
    <div class="flex items-center justify-between"><div class="flex gap-1.5"><span class="h-2 w-2 rounded-full bg-rose-300"></span><span class="h-2 w-2 rounded-full bg-amber-300"></span><span class="h-2 w-2 rounded-full bg-emerald-300"></span></div><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">Platform overview</span></div>
    <div class="mt-7 grid grid-cols-2 gap-3">
      <div class="rounded-2xl bg-blue-50 p-4"><p class="text-xs font-semibold text-blue-700">Platform access</p><p class="mt-2 font-display text-lg font-extrabold text-slate-900">Multi-institute</p></div>
      <div class="rounded-2xl bg-cyan-50 p-4"><p class="text-xs font-semibold text-cyan-800">User experience</p><p class="mt-2 font-display text-lg font-extrabold text-slate-900">Role-based</p></div>
      <div class="col-span-2 rounded-2xl border border-slate-100 p-4"><p class="text-xs font-bold uppercase tracking-wider text-slate-400">Core capabilities</p><div class="mt-3 flex flex-wrap gap-2"><span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600">Institute registration</span><span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600">Student records</span><span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600">Fee management</span><span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600">Academic notes</span></div></div>
    </div>
  </div>
</section>

<section id="overview" class="section-wrap">
  <div class="section-kicker" data-aos="fade-right">Platform overview</div>
  <div class="section-heading-row" data-aos="fade-up"><h2 class="section-title">Purpose-built for <span class="gradient-text">institute operations.</span></h2><p class="section-intro">The platform provides a centralized way to onboard institutes and manage institute-specific activities while ensuring users see the information relevant to their role and institute context.</p></div>
  <div class="mt-8 grid gap-4 md:grid-cols-3">
    <article class="feature-card" data-aos="fade-up"><div class="feature-number">01</div><h3 class="mt-4 font-display text-lg font-extrabold text-slate-900">Centralized administration</h3><p class="mt-2 text-sm leading-7 text-slate-600">A Super Admin oversees institute registration, approval, and platform-level administration.</p></article>
    <article class="feature-card" data-aos="fade-up" data-aos-delay="70"><div class="feature-number">02</div><h3 class="mt-4 font-display text-lg font-extrabold text-slate-900">Dedicated institute space</h3><p class="mt-2 text-sm leading-7 text-slate-600">Each institute can access its own slug-based URL and institute-specific environment.</p></article>
    <article class="feature-card" data-aos="fade-up" data-aos-delay="140"><div class="feature-number">03</div><h3 class="mt-4 font-display text-lg font-extrabold text-slate-900">Role-based dashboards</h3><p class="mt-2 text-sm leading-7 text-slate-600">Super Admins, Institute Admins, and Students access relevant features according to their permissions.</p></article>
  </div>
</section>

<section id="modules" class="section-wrap">
  <div class="section-kicker" data-aos="fade-right">Module directory</div>
  <div class="section-heading-row" data-aos="fade-up"><h2 class="section-title">Core modules that keep <span class="gradient-text">work organized.</span></h2><p class="section-intro">Each module has a defined purpose in the institute workflow, from onboarding and access control to student records and academic resources.</p></div>
  <div class="module-grid">
    <article class="module-card" data-aos="fade-up"><div class="module-top"><span class="module-number">01</span><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-shield-check"></i></span></div><h3>Super Admin Management</h3><p>The Super Admin oversees the platform and manages institute onboarding from a central administrative area.</p><ul><li>Review institute registrations</li><li>Approve or manage institute accounts</li><li>Control institute activation and access</li></ul><div class="module-benefits"><span>Centralized control</span><span>Managed onboarding</span></div></article>
    <article class="module-card" data-aos="fade-up" data-aos-delay="50"><div class="module-top"><span class="module-number">02</span><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-building"></i></span></div><h3>Institute Registration &amp; Management</h3><p>Institutes submit their details and receive a dedicated identity within the platform after the configured approval and activation process.</p><ul><li>Capture institute information</li><li>Assign a unique institute slug</li><li>Manage registration and activation status</li></ul><div class="module-benefits"><span>Unique institute URLs</span><span>Simplified onboarding</span></div></article>
    <article class="module-card" data-aos="fade-up" data-aos-delay="100"><div class="module-top"><span class="module-number">03</span><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-users"></i></span></div><h3>Student Management</h3><p>Manage student records within the relevant institute and make student information available to authorized users.</p><ul><li>Maintain student details</li><li>Support student registration where enabled</li><li>Keep records associated with the relevant institute</li></ul><div class="module-benefits"><span>Organized records</span><span>Institute-wise data</span></div></article>
    <article class="module-card" data-aos="fade-up"><div class="module-top"><span class="module-number">04</span><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-wallet"></i></span></div><h3>Fees Management</h3><p>Maintain student fee information through a centralized interface associated with the relevant student and institute.</p><ul><li>Manage fee-related records</li><li>Keep student fee information organized</li><li>Provide authorized access to relevant records</li></ul><div class="module-benefits"><span>Clear fee records</span><span>Simplified administration</span></div></article>
    <article class="module-card" data-aos="fade-up" data-aos-delay="50"><div class="module-top"><span class="module-number">05</span><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-book-open-cover"></i></span></div><h3>Notes Management</h3><p>Manage academic notes and learning resources centrally so relevant students can access materials made available to them.</p><ul><li>Add and maintain notes</li><li>Organize learning resources</li><li>Provide student access based on permissions</li></ul><div class="module-benefits"><span>Centralized resources</span><span>Easy access</span></div></article>
    <article class="module-card" data-aos="fade-up" data-aos-delay="100"><div class="module-top"><span class="module-number">06</span><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-lock"></i></span></div><h3>Authentication &amp; Role-Based Access</h3><p>Provide role-specific access to the platform and route users to the dashboard appropriate to their role.</p><ul><li>Login and role identification</li><li>Role-based page access</li><li>OTP-based password reset where configured</li></ul><div class="module-benefits"><span>Controlled access</span><span>Account support</span></div></article>
    <article class="module-card" data-aos="fade-up"><div class="module-top"><span class="module-number">07</span><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-browser"></i></span></div><h3>Automatic Institute Landing Page</h3><p>Generate an institute-specific landing page through the configured registration and activation workflow, reducing the need to build each page separately.</p><ul><li>Display institute-specific information</li><li>Use a unique slug-based URL</li><li>Provide relevant registration or login entry points</li></ul><div class="module-benefits"><span>Dedicated online presence</span><span>Reusable page flow</span></div></article>
    <article class="module-card" data-aos="fade-up" data-aos-delay="50"><div class="module-top"><span class="module-number">08</span><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-database"></i></span></div><h3>Multi-Tenant Data Isolation</h3><p>Separate institute-related records by institute context so users work with the data relevant to their own institute.</p><ul><li>Resolve institute context through its slug</li><li>Associate records with the relevant institute</li><li>Apply role and institute access checks</li></ul><div class="module-benefits"><span>Separated records</span><span>Scalable architecture</span></div></article>
  </div>
</section>

<section id="workflow" class="section-wrap">
  <div class="section-kicker" data-aos="fade-right">System workflow</div>
  <div class="section-heading-row" data-aos="fade-up"><h2 class="section-title">From registration to <span class="gradient-text">daily operations.</span></h2><p class="section-intro">The platform follows an institute onboarding workflow, then provides role-based access to institute-specific features.</p></div>
  <div class="workflow-grid">
    <article class="workflow-card" data-aos="fade-up"><span class="step">01</span><h3>Institute registers</h3><p>The institute submits its information through the registration workflow.</p></article>
    <article class="workflow-card" data-aos="fade-up" data-aos-delay="60"><span class="step">02</span><h3>Super Admin reviews</h3><p>The registration is reviewed and the institute is activated according to the configured process.</p></article>
    <article class="workflow-card" data-aos="fade-up" data-aos-delay="120"><span class="step">03</span><h3>Dedicated environment</h3><p>The institute uses its unique slug-based URL and institute-specific context.</p></article>
    <article class="workflow-card" data-aos="fade-up" data-aos-delay="180"><span class="step">04</span><h3>Role-based operations</h3><p>Authorized users access student, fee, notes, and other available features.</p></article>
  </div>
</section>

<section id="roles" class="section-wrap">
  <div class="section-kicker" data-aos="fade-right">Access model</div>
  <h2 class="section-title" data-aos="fade-up">The right dashboard for <span class="gradient-text">each role.</span></h2>
  <div class="roles-grid">
    <article class="role-card" data-aos="fade-up"><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-shield-check"></i></span><h3 class="mt-4">Super Admin</h3><p>Oversees platform-level administration, institute registrations, approvals, and activation.</p></article>
    <article class="role-card" data-aos="fade-up" data-aos-delay="70"><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-building"></i></span><h3 class="mt-4">Institute Admin</h3><p>Manages institute-specific student information, fee records, notes, and other permitted institute features.</p></article>
    <article class="role-card" data-aos="fade-up" data-aos-delay="140"><span class="module-icon" aria-hidden="true"><i class="fi fi-rr-user"></i></span><h3 class="mt-4">Student</h3><p>Accesses the student dashboard and the learning resources or other features made available to the student.</p></article>
  </div>
</section>

<section id="technology" class="section-wrap">
  <div class="section-kicker" data-aos="fade-right">Technology &amp; architecture</div>
  <h2 class="section-title" data-aos="fade-up">Designed around <span class="gradient-text">maintainable web workflows.</span></h2>
  <p class="section-intro mt-4" data-aos="fade-up">The project combines server-side application logic, database-backed records, role-based authorization, and institute-aware routing.</p>
  <div class="tech-grid">
    <article class="tech-card" data-aos="fade-up"><span class="tech-icon"><i class="fi fi-rr-code"></i></span><div><h3>Backend</h3><p>ASP.NET Core MVC / .NET Core MVC</p></div></article>
    <article class="tech-card" data-aos="fade-up" data-aos-delay="60"><span class="tech-icon"><i class="fi fi-rr-database"></i></span><div><h3>Database</h3><p>Database-backed institute, student, and fee records</p></div></article>
    <article class="tech-card" data-aos="fade-up" data-aos-delay="120"><span class="tech-icon"><i class="fi fi-rr-browser"></i></span><div><h3>Authorization</h3><p>Authentication, role-based permissions, and institute context</p></div></article>
    <article class="tech-card" data-aos="fade-up" data-aos-delay="180"><span class="tech-icon"><i class="fi fi-rr-server"></i></span><div><h3>Hosting &amp; deployment</h3><p>Web application deployment and server configuration</p></div></article>
  </div>
</section>

<section class="section-wrap">
  <div class="cta-panel" data-aos="zoom-in"><div class="cta-orb" aria-hidden="true"></div><p class="text-sm font-bold uppercase tracking-[.18em] text-blue-200">Project summary</p><h2 class="mt-3 max-w-2xl font-display text-3xl font-extrabold leading-tight text-white sm:text-4xl">A structured platform for multi-institute management.</h2><p class="mt-4 max-w-2xl leading-7 text-blue-100">The Institute Management Portal brings institute onboarding, student and fee records, academic notes, role-based dashboards, and institute-wise data separation into one organized workflow.</p></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
