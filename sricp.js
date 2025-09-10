// Scroll suave para links internos
document.querySelectorAll('nav a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const targetID = link.getAttribute('href').slice(1);
      const target = document.getElementById(targetID);
      if (target) {
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });
  
  // Animação fade-in das seções
  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });
  
  document.querySelectorAll('section').forEach(section => {
    observer.observe(section);
  });
  
  // Movimento do trem conforme o scroll
  const train = document.getElementById('scroll-train');
  window.addEventListener('scroll', () => {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrollPercent = scrollTop / docHeight;
    const minTop = 50;
    const maxTop = window.innerHeight * 0.9;
    train.style.top = minTop + scrollPercent * (maxTop - minTop) + 'px';
  });
  
  // Transição suave ao sair para qualquer link (exceto anchors e mailto)
  document.querySelectorAll('a[href]').forEach(link => {
    const href = link.getAttribute('href');
    if (!href.startsWith('#') && !href.startsWith('mailto:')) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        document.body.classList.add('fade-out');
        const destination = this.href;
        setTimeout(() => {
          window.location.href = destination;
        }, 500); // tempo da transição
      });
    }
  });
  
  // Código para o slider funcionar
  const slides = document.querySelector('.slides');
  const slideImages = document.querySelectorAll('.slides img');
  const prevBtn = document.querySelector('.prev');
  const nextBtn = document.querySelector('.next');
  
  let currentIndex = 0;
  
  function updateSlidePosition() {
    const slideWidth = slideImages[0].clientWidth;
    slides.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
  }
  
  nextBtn.addEventListener('click', () => {
    currentIndex++;
    if (currentIndex >= slideImages.length) {
      currentIndex = 0;
    }
    updateSlidePosition();
  });
  
  prevBtn.addEventListener('click', () => {
    currentIndex--;
    if (currentIndex < 0) {
      currentIndex = slideImages.length - 1;
    }
    updateSlidePosition();
  });
  
  window.addEventListener('load', updateSlidePosition);
  window.addEventListener('resize', updateSlidePosition);
  
  // Espera o carregamento completo da página
  document.addEventListener("DOMContentLoaded", function () {
    const noticias = document.querySelectorAll(".noticia");

    noticias.forEach((noticia) => {
      noticia.addEventListener("mouseenter", () => {
        noticia.classList.add("noticia-destaque");
      });

      noticia.addEventListener("mouseleave", () => {
        noticia.classList.remove("noticia-destaque");
      });
    });
  });

document.addEventListener('DOMContentLoaded', function() {
    // Configuração do slider automático
    const slides = document.querySelector('.slides');
    const images = document.querySelectorAll('.slides img');
    const indicators = document.querySelectorAll('.indicator');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    
    let currentIndex = 0;
    let intervalTime = 5000; // 5 segundos
    let slideInterval;
    
    // Inicializar o slider
    function initSlider() {
        // Clonar a primeira e última imagem para um efeito contínuo
        const firstClone = images[0].cloneNode(true);
        const lastClone = images[images.length - 1].cloneNode(true);
        
        slides.appendChild(firstClone);
        slides.insertBefore(lastClone, images[0]);
        
        updateSlidePosition();
        startSlideShow();
    }
    
    // Atualizar a posição do slide
    function updateSlidePosition() {
        const slideWidth = document.querySelector('.slides img').clientWidth;
        slides.style.transform = `translateX(${-slideWidth * (currentIndex + 1)}px)`;
        
        // Atualizar indicadores
        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === currentIndex);
        });
    }
    
    // Avançar para o próximo slide
    function nextSlide() {
        currentIndex = (currentIndex + 1) % images.length;
        updateSlidePosition();
        
        // Se for o último slide, reposicionar sem animação
        if (currentIndex === 0) {
            setTimeout(() => {
                slides.style.transition = 'none';
                currentIndex = 0;
                updateSlidePosition();
                setTimeout(() => {
                    slides.style.transition = 'transform 0.8s ease-in-out';
                }, 50);
            }, 800);
        }
    }
    
    // Voltar para o slide anterior
    function prevSlide() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        updateSlidePosition();
        
        // Se for o primeiro slide, reposicionar sem animação
        if (currentIndex === images.length - 1) {
            setTimeout(() => {
                slides.style.transition = 'none';
                currentIndex = images.length - 1;
                updateSlidePosition();
                setTimeout(() => {
                    slides.style.transition = 'transform 0.8s ease-in-out';
                }, 50);
            }, 800);
        }
    }
    
    // Iniciar o slideshow automático
    function startSlideShow() {
        slideInterval = setInterval(nextSlide, intervalTime);
    }
    
    // Parar o slideshow automático
    function stopSlideShow() {
        clearInterval(slideInterval);
    }
    
    // Event listeners para os botões
    nextBtn.addEventListener('click', () => {
        stopSlideShow();
        nextSlide();
        startSlideShow();
    });
    
    prevBtn.addEventListener('click', () => {
        stopSlideShow();
        prevSlide();
        startSlideShow();
    });
    
    // Event listeners para os indicadores
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            stopSlideShow();
            currentIndex = index;
            updateSlidePosition();
            startSlideShow();
        });
    });
    
    // Inicializar o slider
    initSlider();
    
    // Animação de revelação das seções ao rolar
    function checkVisibility() {
        const sections = document.querySelectorAll('section');
        
        sections.forEach(section => {
            const sectionTop = section.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (sectionTop < windowHeight * 0.85) {
                section.classList.add('visible');
            }
        });
    }
    
    // Verificar a visibilidade das seções ao carregar e ao rolar
    window.addEventListener('load', checkVisibility);
    window.addEventListener('scroll', checkVisibility);
    
    // Verificar inicialmente
    checkVisibility();
});

  