document.addEventListener('DOMContentLoaded', function(){

    const galleries = document.querySelectorAll('.easysiga-gallery');

    if (!galleries.length) return;

    galleries.forEach(function(gallery){

        // Get unique class like easysiga-gallery-95
        let uniqueClass = [...gallery.classList].find(c => c.startsWith('easysiga-gallery-'));
        if(!uniqueClass) return;

        // Find correct lightbox using class (FIX)
        let lightbox = document.querySelector('.' + uniqueClass + '-lightbox');
        if(!lightbox) return;

        // Move lightbox to body (only once)
        if(!lightbox.classList.contains('moved')){
            document.body.appendChild(lightbox);
            lightbox.classList.add('moved');
        }

        let triggers = gallery.querySelectorAll('img[data-full]');
        let img = lightbox.querySelector('img');

        if(!img || !triggers.length) return;

        let index = 0;

        /* ==============================
           OPEN LIGHTBOX
        ==============================*/
        triggers.forEach((el, i) => {
            el.addEventListener('click', function(e){
                e.preventDefault();
                e.stopPropagation();

                index = i;
                img.src = this.dataset.full;

                lightbox.classList.add('active');
            });
        });

        /* ==============================
           CLOSE BUTTON
        ==============================*/
        let closeBtn = lightbox.querySelector('[class*="-close"]');
        if(closeBtn){
            closeBtn.addEventListener('click', function(e){
                e.stopPropagation();
                lightbox.classList.remove('active');
            });
        }

        /* ==============================
           OUTSIDE CLICK CLOSE
        ==============================*/
        lightbox.addEventListener('click', function(e){
            if (e.target === lightbox) {
                lightbox.classList.remove('active');
            }
        });

        /* ==============================
           PREVENT IMAGE CLICK CLOSE
        ==============================*/
        img.addEventListener('click', function(e){
            e.stopPropagation();
        });

        /* ==============================
           NEXT BUTTON
        ==============================*/
        let nextBtn = lightbox.querySelector('[class*="-next"]');
        if(nextBtn){
            nextBtn.addEventListener('click', function(e){
                e.stopPropagation();
                index = (index + 1) % triggers.length;
                img.src = triggers[index].dataset.full;
            });
        }

        /* ==============================
           PREV BUTTON
        ==============================*/
        let prevBtn = lightbox.querySelector('[class*="-prev"]');
        if(prevBtn){
            prevBtn.addEventListener('click', function(e){
                e.stopPropagation();
                index = (index - 1 + triggers.length) % triggers.length;
                img.src = triggers[index].dataset.full;
            });
        }

    });

    /* ==============================
       ESC KEY CLOSE (GLOBAL)
    ==============================*/
    document.addEventListener('keydown', function(e){
        if(e.key === 'Escape'){
            document.querySelectorAll('[class*="-lightbox"].active')
                .forEach(lb => lb.classList.remove('active'));
        }
    });

});