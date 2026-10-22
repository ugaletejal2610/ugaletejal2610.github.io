<?php
$pageTitle = 'CRM Product | Multi-Module Role-Based CRM';
$pageDescription = 'Explore a multi-module CRM with admin-managed data, role-based member access, document automation, performance management, ticket raising, and Brevo email integration.';
require __DIR__ . '/includes/header.php';
$modules = [
  ['01','Team Management','users','Create and manage team records in one place. Administrators maintain team information, while authorized members can access the team details relevant to their role.','Team organization','Role-based visibility'],
  ['02','Lecture Management','calendar-days','Create and maintain lecture information for relevant members. The module helps keep training and learning activities organized within the CRM.','Centralized lecture details','Organized learning activities'],
  ['03','Intern Task Management','list-checks','Create and manage intern tasks and make the relevant tasks available to the respective intern or team based on the configured workflow.','Task organization','Clear responsibilities'],
  ['04','Intern Card','id-card','Maintain intern card information through a dedicated module. Authorized members can access the card details made available to them.','Organized intern records','Convenient access'],
  ['05','Notes Management','book-open','Create and manage notes or learning resources centrally, making relevant content available to the appropriate role members.','Centralized notes','Knowledge sharing'],
  ['06','Add Documents','folder-open','Add and organize documents in the CRM. The system makes relevant document information available to authorized members according to configured permissions.','Organized files','Controlled access'],
  ['07','Certificate Generation','award','Prepare standardized certificates using the information maintained in the CRM, supporting consistent formatting and simpler document preparation.','Standardized certificates','PDF document workflow'],
  ['08','Internship Completion Certificate','graduation-cap','Manage internship completion certificate details and prepare completion documentation for the respective intern through the configured workflow.','Completion documentation','Consistent formats'],
  ['09','Salary Slip Management','wallet','Prepare structured salary slips using available salary information and generate salary slip documents through the configured workflow.','Organized salary records','PDF documentation'],
  ['10','KRA Management','target','Create and manage Key Result Areas, helping define performance expectations and make the relevant KRA information available to the respective members.','Defined expectations','Structured performance goals'],
  ['11','Intern Performance Matrix','chart','Create a performance matrix with defined parameters, evaluate interns, publish the assessment, and let the intern view or download the PDF.','Structured evaluation','Published assessment records'],
  ['12','Ticket Raising','ticket','Allow permitted members to raise tickets for issues or requests. Tickets are recorded in the CRM and made available to the appropriate authorized roles for management.','Centralized issue records','Organized support requests'],
];

$moduleIcons = [
  'users' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
  'calendar-days' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18M8 15h.01M12 15h.01M16 15h.01M8 18h.01M12 18h.01"/></svg>',
  'list-checks' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 6 2 2 4-4M13 6h8M3 12l2 2 4-4M13 12h8M3 18l2 2 4-4M13 18h8"/></svg>',
  'id-card' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M5 16c.7-2 5.3-2 6 0M14 10h5M14 14h5"/></svg>',
  'book-open' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7v14M3 18V5a2 2 0 0 1 2-2h4a3 3 0 0 1 3 3 3 3 0 0 1 3-3h4a2 2 0 0 1 2 2v13h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>',
  'folder-open' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h6l2 2h10v12H3z"/><path d="M3 11h18l-2 8H5z"/></svg>',
  'award' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="m8.2 13-1.2 9 5-3 5 3-1.2-9"/></svg>',
  'graduation-cap' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m2 10 10-5 10 5-10 5zM6 12v5c4 3 8 3 12 0v-5M22 10v6"/></svg>',
  'wallet' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 8h16a2 2 0 0 1 2 2v3h-6a2 2 0 0 1 0-4h6M16 11h.01"/></svg>',
  'target' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/><path d="m16 8 5-5"/></svg>',
  'chart' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18M8 16v-4M13 16V6M18 16V9"/></svg>',
  'ticket' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8a2 2 0 0 0 0 4v4a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4a2 2 0 0 1 0-4V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2z"/><path d="M13 5v2M13 11v2M13 17v2"/></svg>'
];

?>
<section id="top" class="crm-hero relative mx-auto max-w-6xl px-5 pb-20 pt-36 md:pb-24 md:pt-44 lg:px-8">
  <div class="max-w-3xl" data-aos="fade-up">
    <div class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-4 py-2 text-sm font-semibold text-blue-700 shadow-sm"><span class="status-dot"></span> Multi-module · Role-based CRM</div>
    <p class="mt-7 text-sm font-bold uppercase tracking-[.22em] text-bluebrand">CRM product overview</p>
    <h1 class="mt-4 font-display text-4xl font-extrabold leading-[1.12] tracking-tight text-ink sm:text-5xl lg:text-6xl">One CRM. <span class="gradient-text">Multiple workflows.</span></h1>
    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">A centralized, role-based CRM platform for managing teams, learning activities, tasks, documentation, performance processes, and support requests. Administrators manage every module from one place, while each member sees exactly the information and features their role allows.</p>
    <div class="mt-8 flex flex-wrap gap-3"><a href="#modules" class="button-primary">Explore modules <span><i class="fi fi-rr-arrow-small-down"></i></span></a><a href="index.php#contact" class="button-secondary">Discuss this project <span><i class="fi fi-rr-arrow-small-right ic-ne"></i></span></a></div>
  </div>
  <div class="crm-highlight-grid mt-12" data-aos="fade-up" data-aos-delay="120">
    <div class="highlight-card"><span class="highlight-symbol">01</span><h3>Admin-managed data</h3><p>Centralized creation and maintenance of module information.</p></div>
    <div class="highlight-card"><span class="highlight-symbol">02</span><h3>Role-based access</h3><p>Relevant records and features shown to authorized members.</p></div>
    <div class="highlight-card"><span class="highlight-symbol">03</span><h3>Document workflows</h3><p>Structured certificate and salary slip preparation.</p></div>
    <div class="highlight-card"><span class="highlight-symbol">04</span><h3>Email integration</h3><p>Brevo integration for configured email-sending workflows.</p></div>
  </div>
</section>

<section id="workflow" class="section-wrap">
  <div class="section-kicker" data-aos="fade-right">How it works</div>
  <div class="section-heading-row" data-aos="fade-up"><h2 class="section-title">One controlled workflow, <span class="gradient-text">role-based access.</span></h2><p class="section-intro">Module data is managed centrally and presented to members according to the permissions configured in the CRM.</p></div>
  <div class="workflow-grid mt-9">
    <article class="workflow-step" data-aos="fade-up"><span>01</span><div class="workflow-icon"><span><i class="fi fi-rr-user"></i></span></div><h3>Admin creates or manages</h3><p>Authorized administrators enter and maintain information in the relevant modules.</p></article>
    <article class="workflow-step" data-aos="fade-up" data-aos-delay="80"><span>02</span><div class="workflow-icon"><span><i class="fi fi-rr-database"></i></span></div><h3>CRM organizes records</h3><p>Module information is stored and managed within the application's data workflow.</p></article>
    <article class="workflow-step" data-aos="fade-up" data-aos-delay="160"><span>03</span><div class="workflow-icon"><span><i class="fi fi-rr-users"></i></span></div><h3>Members access relevant data</h3><p>Respective role members see the information and functionality allowed by their permissions.</p></article>
  </div>
</section>

<section id="modules" class="section-wrap">
  <div class="section-kicker" data-aos="fade-right">Module directory</div>
  <div class="section-heading-row" data-aos="fade-up"><h2 class="section-title">Everything organized into <span class="gradient-text">dedicated modules.</span></h2><p class="section-intro">Each module supports a defined operational workflow with administrator-managed information and role-based visibility.</p></div>
  <div class="module-grid mt-9">
    <?php foreach ($modules as $module): ?>
      <article class="module-card" data-aos="fade-up">
        <div class="module-card-top"><span class="module-number"><?= htmlspecialchars($module[0], ENT_QUOTES, 'UTF-8') ?></span><span class="module-icon" aria-hidden="true"><?= $moduleIcons[$module[2]] ?? ''; ?></span></div>
        <h3><?= htmlspecialchars($module[1], ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars($module[3], ENT_QUOTES, 'UTF-8') ?></p>
        <div class="module-benefits"><span><?= htmlspecialchars($module[4], ENT_QUOTES, 'UTF-8') ?></span><span><?= htmlspecialchars($module[5], ENT_QUOTES, 'UTF-8') ?></span></div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="email-integration" class="section-wrap">
  <div class="email-panel" data-aos="zoom-in">
    <div class="email-panel-icon"><span><i class="fi fi-rr-envelope"></i></span></div>
    <div class="max-w-3xl">
      <p class="text-sm font-bold uppercase tracking-[.18em] text-blue-200">Email communication</p>
      <h2 class="mt-3 font-display text-3xl font-extrabold text-white sm:text-4xl">Brevo Email Integration</h2>
      <p class="mt-4 leading-7 text-blue-100">Brevo powers the CRM's email delivery. The application prepares each recipient and message, and Brevo sends it — so communication stays consistent and nobody has to send emails by hand.</p>
      <div class="mt-6 grid gap-3 sm:grid-cols-3">
        <div class="email-feature"><strong>01</strong><span>Triggered from the application</span></div>
        <div class="email-feature"><strong>02</strong><span>Prepared recipients and content</span></div>
        <div class="email-feature"><strong>03</strong><span>One reliable delivery channel</span></div>
      </div>
      
    </div>
  </div>
</section>

<section id="technology" class="section-wrap">
  <div class="section-kicker" data-aos="fade-right">Technology stack</div>
  <h2 class="section-title" data-aos="fade-up">Built with practical <span class="gradient-text">web technologies.</span></h2>
  <div class="tech-grid mt-8">
    <div class="tech-card" data-aos="fade-up"><span class="tech-icon"><i class="fi fi-rr-code"></i></span><div><h3>Backend</h3><p>C# and ASP.NET Web Forms</p></div></div>
    <div class="tech-card" data-aos="fade-up" data-aos-delay="60"><span class="tech-icon"><i class="fi fi-rr-database"></i></span><div><h3>Database</h3><p>Microsoft SQL Server and stored procedures</p></div></div>
    <div class="tech-card" data-aos="fade-up" data-aos-delay="120"><span class="tech-icon"><i class="fi fi-rr-file-pdf"></i></span><div><h3>PDF workflows</h3><p>Certificate and salary slip document generation</p></div></div>
    <div class="tech-card" data-aos="fade-up" data-aos-delay="180"><span class="tech-icon"><i class="fi fi-rr-envelope"></i></span><div><h3>Email integration</h3><p>Brevo email-sending integration</p></div></div>
  </div>
</section>

<section class="section-wrap">
  <div class="cta-panel" data-aos="zoom-in">
    <div class="cta-orb" aria-hidden="true"></div><p class="text-sm font-bold uppercase tracking-[.18em] text-blue-200">Project inquiry</p>
    <h2 class="mt-3 max-w-2xl font-display text-3xl font-extrabold leading-tight text-white sm:text-4xl">A centralized way to manage everyday workflows.</h2>
    <p class="mt-4 max-w-xl leading-7 text-blue-100">Curious how it was built? Let's talk about the modules, workflows, and architecture behind it.</p>
    <a href="index.php#contact" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 font-bold text-blue-700 transition hover:-translate-y-0.5 hover:bg-blue-50">Start a conversation <span><i class="fi fi-rr-arrow-small-right ic-ne"></i></span></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
