// =========================================================
// YEAR
// =========================================================
document.getElementById('year').textContent = new Date().getFullYear();

// =========================================================
// NAV TOGGLE (mobile menu)
// =========================================================
const navToggle = document.getElementById('navToggle');
const navLinks = document.querySelector('.nav__links');
navToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
navLinks.querySelectorAll('a').forEach(a =>
  a.addEventListener('click', () => navLinks.classList.remove('open'))
);

// =========================================================
// TERMINAL TYPEWRITER — signature hero element
// =========================================================
const typeLine = document.getElementById('typeLine');
const terminalOutput = document.getElementById('terminalOutput');

const commands = [
  {
    cmd: 'whoami',
    output: ['<span class="ok">isaac</span> — IT student @ ATC · Full-stack developer · aspiring ethical hacker · System administration']
  },
  {
    cmd: 'cat skills.txt',
    output: [
      'HTML · CSS · JavaScript · PHP · MySQL · PTHON · C · C++ · JAVA · BOOTSTRAP · NODE.JS · ADOBE PHOTOSHOP & ILLUSTRATOR',
      '<span class="warn">Linux · Nmap · Burp Suite · Bash · Ps1 · Vbs · Termux</span> (lab practice)'
    ]
  },
  {
    cmd: './scan-mindset.sh',
    output: [
      'curiosity ......... <span class="ok">100%</span>',
      'consistency ....... <span class="ok">running</span>',
      'Professionalism ...... <span class="ok">High</span>',
      'break things safely  <span class="ok">only in my own lab</span>'
    ]
  }
];

let cmdIndex = 0;

function typeCommand() {
  const { cmd, output } = commands[cmdIndex];
  let charIndex = 0;
  typeLine.textContent = '';

  const typing = setInterval(() => {
    typeLine.textContent = cmd.slice(0, charIndex + 1);
    charIndex++;
    if (charIndex === cmd.length) {
      clearInterval(typing);
      setTimeout(() => {
        output.forEach((line, i) => {
          setTimeout(() => {
            const p = document.createElement('p');
            p.innerHTML = line;
            terminalOutput.appendChild(p);
          }, i * 260);
        });
        setTimeout(() => {
          cmdIndex = (cmdIndex + 1) % commands.length;
          if (cmdIndex === 0) {
            setTimeout(() => { terminalOutput.innerHTML = ''; typeCommand(); }, 1400);
          } else {
            typeCommand();
          }
        }, output.length * 260 + 1200);
      }, 300);
    }
  }, 55);
}

typeCommand();

// =========================================================
// SKILL BARS — animate when scrolled into view
// =========================================================
const bars = document.querySelectorAll('.bar span');
const barObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const el = entry.target;
      el.style.width = el.dataset.level + '%';
      barObserver.unobserve(el);
    }
  });
}, { threshold: 0.4 });
bars.forEach(bar => barObserver.observe(bar));

// =========================================================
// SCROLL REVEAL for sections/cards
// =========================================================
const revealTargets = document.querySelectorAll('.skill-card, .project-card, .about__grid, .contact__grid');
revealTargets.forEach(el => {
  el.style.opacity = 0;
  el.style.transform = 'translateY(24px)';
  el.style.transition = 'opacity .6s ease, transform .6s ease';
});
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = 1;
      entry.target.style.transform = 'translateY(0)';
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });
revealTargets.forEach(el => revealObserver.observe(el));

// =========================================================
// CONTACT FORM — submit via fetch to contact.php
// =========================================================
const form = document.getElementById('contactForm');
const status = document.getElementById('formStatus');

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  status.textContent = 'Inatuma...';
  status.className = 'form__status';

  const data = new FormData(form);

  try {
    const res = await fetch(form.action, { method: 'POST', body: data });
    const result = await res.json();

    if (result.success) {
      status.textContent = 'Thanks! Your Message Sent.';
      status.className = 'form__status ok';
      form.reset();
    } else {
      status.textContent = result.message || 'There is problem please try again.';
      status.className = 'form__status err';
    }
  } catch (err) {
    // Fallback: PHP haipatikani (mfano: unafungua faili moja kwa moja bila server)
    status.textContent = 'PHP server unfortunatly not found. Make Sure Your Connected to PHP Server';
    status.className = 'form__status err';
  }
});
