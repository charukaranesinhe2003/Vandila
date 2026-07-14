(function(){
  'use strict';
  document.documentElement.classList.add('experience-enhanced');
  const form=document.querySelector('[data-experience-form]');
  const steps=form?Array.from(form.querySelectorAll('[data-step]')):[];let step=0;
  const previous=form?.querySelector('[data-prev-step]'),next=form?.querySelector('[data-next-step]'),submit=form?.querySelector('[data-submit-experience]');
  function showStep(index){step=Math.max(0,Math.min(steps.length-1,index));steps.forEach((node,i)=>node.classList.toggle('active',i===step));if(previous)previous.hidden=step===0;if(next)next.hidden=step===steps.length-1;if(submit)submit.hidden=step!==steps.length-1;const text=form?.querySelector('[data-progress-text]'),bar=form?.querySelector('[data-progress-bar]');if(text)text.textContent='Step '+(step+1)+' of '+steps.length;if(bar)bar.style.width=((step+1)/steps.length*100)+'%';form?.querySelectorAll('.form-progress li').forEach((item,i)=>item.classList.toggle('active',i<=step));}
  function validateStep(index){const fields=Array.from(steps[index].querySelectorAll('input,select,textarea')).filter(input=>input.type!=='hidden');let valid=true;fields.forEach(input=>{const okay=input.checkValidity();input.setAttribute('aria-invalid',okay?'false':'true');const error=input.closest('label')?.querySelector('[data-field-error]');if(error)error.textContent=okay?'':input.validationMessage;if(!okay)valid=false;});if(!valid)fields.find(input=>!input.checkValidity())?.focus();return valid;}
  previous?.addEventListener('click',()=>showStep(step-1));next?.addEventListener('click',()=>{if(validateStep(step)){showStep(step+1);form.scrollIntoView({behavior:'smooth',block:'start'});}});showStep(0);
  form?.addEventListener('input',event=>{if(event.target.matches('input,select,textarea'))event.target.setAttribute('aria-invalid','false');});
  document.querySelector('[data-filter-toggle]')?.addEventListener('click',event=>{const filters=document.querySelector('[data-filter-form]'),open=filters?.classList.toggle('is-open');event.currentTarget.setAttribute('aria-expanded',open?'true':'false');});

  const labels=['Poor','Fair','Good','Very good','Excellent'];
  function updateRating(){const selected=form?.querySelector('input[name=rating]:checked'),value=parseInt(selected?.value||'5',10);form?.querySelectorAll('.rating-control label').forEach(label=>label.classList.toggle('is-filled',parseInt(label.querySelector('input').value,10)<=value));const output=form?.querySelector('[data-rating-label]');if(output)output.textContent=value+' — '+labels[value-1];}
  form?.querySelectorAll('input[name=rating]').forEach(input=>input.addEventListener('change',updateRating));updateRating();
  form?.querySelectorAll('[data-character-count]').forEach(counter=>{const input=form.elements[counter.dataset.characterCount],update=()=>counter.textContent=input.value.length+' / '+input.maxLength;input.addEventListener('input',update);update();});

  const uploader=form?.querySelector('[data-uploader]'),fileInput=uploader?.querySelector('[data-photo-input]'),dropzone=uploader?.querySelector('[data-dropzone]'),previews=uploader?.querySelector('[data-photo-previews]'),status=uploader?.querySelector('[data-upload-status]'),coverInput=form?.querySelector('[data-cover-index]');let photos=[];
  const key=file=>[file.name,file.size,file.lastModified].join('::');
  function syncFiles(){if(!fileInput)return;try{const transfer=new DataTransfer();photos.forEach(item=>transfer.items.add(item.file));fileInput.files=transfer.files;}catch(error){}}
  function renderPhotos(){if(!previews)return;previews.innerHTML='';photos.forEach((item,index)=>{const card=document.createElement('article');card.className='photo-preview-card'+(index===0?' is-cover':'');card.dataset.photoKey=item.key;card.draggable=true;card.title='Drag to reorder this photo';const image=document.createElement('img');image.src=item.url;image.alt='Preview of '+item.file.name;const body=document.createElement('div');body.className='photo-preview-card__body';const name=document.createElement('strong');name.textContent=item.file.name;name.title=item.file.name;const meta=document.createElement('small');meta.textContent=(item.file.size/1048576).toFixed(1)+' MB · '+(index===0?'Cover photo':'Ready');const alt=document.createElement('input');alt.name='photo_alt[]';alt.value=item.alt;alt.maxLength=180;alt.placeholder='Describe this photo';alt.setAttribute('aria-label','Alt text for '+item.file.name);const actions=document.createElement('div');actions.className='photo-preview-card__actions';actions.innerHTML='<button type="button" data-move-photo="left" aria-label="Move photo left"><i class="fas fa-arrow-left"></i></button><button type="button" data-move-photo="right" aria-label="Move photo right"><i class="fas fa-arrow-right"></i></button><button type="button" data-set-cover aria-label="Set as cover"><i class="fas fa-star"></i></button><button type="button" data-remove-photo aria-label="Remove photo"><i class="fas fa-trash"></i></button>';body.append(name,meta,alt,actions);card.append(image,body);previews.appendChild(card);});if(status){status.hidden=!photos.length;status.querySelector('span').textContent=photos.length+' of 5 photos ready';}if(coverInput)coverInput.value='0';syncFiles();}
  function addPhotos(files){const incoming=Array.from(files||[]),known=new Set(photos.map(item=>item.key));let rejected=0;incoming.forEach(file=>{const fileKey=key(file);if(known.has(fileKey))return;if(photos.length>=5||!['image/jpeg','image/png','image/webp'].includes(file.type)||file.size>5242880){rejected++;return;}photos.push({key:fileKey,file,url:URL.createObjectURL(file),alt:''});known.add(fileKey);});if(rejected)alert(rejected+' photo'+(rejected===1?' was':'s were')+' skipped. Use up to five JPG, PNG, or WebP images of 5 MB each.');renderPhotos();}
  fileInput?.addEventListener('change',()=>addPhotos(fileInput.files));['dragenter','dragover'].forEach(name=>dropzone?.addEventListener(name,event=>{event.preventDefault();dropzone.classList.add('drag-over');}));['dragleave','drop'].forEach(name=>dropzone?.addEventListener(name,event=>{event.preventDefault();dropzone.classList.remove('drag-over');}));dropzone?.addEventListener('drop',event=>addPhotos(event.dataTransfer?.files));
  previews?.addEventListener('input',event=>{if(event.target.name==='photo_alt[]'){const item=photos.find(photo=>photo.key===event.target.closest('[data-photo-key]').dataset.photoKey);if(item)item.alt=event.target.value;}});
  previews?.addEventListener('click',event=>{const card=event.target.closest('[data-photo-key]');if(!card)return;const index=photos.findIndex(item=>item.key===card.dataset.photoKey);if(index<0)return;if(event.target.closest('[data-remove-photo]')){URL.revokeObjectURL(photos[index].url);photos.splice(index,1);}else if(event.target.closest('[data-set-cover]')&&index>0){photos.unshift(photos.splice(index,1)[0]);}else{const direction=event.target.closest('[data-move-photo]')?.dataset.movePhoto,target=direction==='left'?index-1:direction==='right'?index+1:index;if(target>=0&&target<photos.length)[photos[index],photos[target]]=[photos[target],photos[index]];}renderPhotos();});
  let draggedKey='';previews?.addEventListener('dragstart',event=>{const card=event.target.closest('[data-photo-key]');if(!card)return;draggedKey=card.dataset.photoKey;event.dataTransfer.effectAllowed='move';});previews?.addEventListener('dragover',event=>{if(event.target.closest('[data-photo-key]'))event.preventDefault();});previews?.addEventListener('drop',event=>{event.preventDefault();const targetKey=event.target.closest('[data-photo-key]')?.dataset.photoKey;if(!draggedKey||!targetKey||draggedKey===targetKey)return;const from=photos.findIndex(item=>item.key===draggedKey),to=photos.findIndex(item=>item.key===targetKey);photos.splice(to,0,photos.splice(from,1)[0]);draggedKey='';renderPhotos();});
  uploader?.querySelector('[data-clear-photos]')?.addEventListener('click',()=>{photos.forEach(item=>URL.revokeObjectURL(item.url));photos=[];renderPhotos();});
  form?.addEventListener('submit',event=>{for(let i=0;i<steps.length;i++){if(!validateStep(i)){event.preventDefault();showStep(i);return;}}syncFiles();if(submit){submit.disabled=true;submit.innerHTML='<i class="fas fa-circle-notch fa-spin"></i> Submitting securely...';}});

  function initExperienceCarousels() {
    document.querySelectorAll('[data-experience-carousel]:not(.is-initialized)').forEach(carousel => {
      carousel.classList.add('is-initialized');
      const track = carousel.querySelector('[data-carousel-track]');
      const slides = Array.from(track.querySelectorAll('[data-carousel-slide]'));
      const dots = Array.from(carousel.querySelectorAll('.story-carousel__dots span'));
      const prevBtn = carousel.querySelector('[data-carousel-prev]');
      const nextBtn = carousel.querySelector('[data-carousel-next]');
      let currentIndex = 0;
      let startX = 0, isSwiping = false;
      function goToSlide(index) {
        if (index < 0 || index >= slides.length) return;
        slides[currentIndex].classList.remove('is-active');
        if(dots[currentIndex]) dots[currentIndex].classList.remove('is-active');
        currentIndex = index;
        slides[currentIndex].classList.add('is-active');
        if(dots[currentIndex]) dots[currentIndex].classList.add('is-active');
      }
      prevBtn?.addEventListener('click', (e) => { e.stopPropagation(); goToSlide(currentIndex > 0 ? currentIndex - 1 : slides.length - 1); });
      nextBtn?.addEventListener('click', (e) => { e.stopPropagation(); goToSlide(currentIndex < slides.length - 1 ? currentIndex + 1 : 0); });
      track.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; isSwiping = true; }, { passive: true });
      track.addEventListener('touchmove', (e) => {
        if (!isSwiping) return;
        const diff = startX - e.touches[0].clientX;
        if (Math.abs(diff) > 50) {
          isSwiping = false;
          if (diff > 0) goToSlide(currentIndex < slides.length - 1 ? currentIndex + 1 : 0);
          else goToSlide(currentIndex > 0 ? currentIndex - 1 : slides.length - 1);
        }
      }, { passive: true });
      track.addEventListener('touchend', () => { isSwiping = false; });
    });
  }
  initExperienceCarousels();

  const modal=document.getElementById('experienceModal');let trigger=null,currentStoryTitle='';
  const modalField=name=>modal?.querySelector('[data-modal-'+name+']');
  function openStory(card,button){let data={};try{data=JSON.parse(card.dataset.experience||'{}');}catch(error){return;}trigger=button||card;currentStoryTitle=data.title||'Traveler experience';const gallery=modalField('gallery');gallery.innerHTML='';(data.photos||[]).filter(Boolean).forEach((src,index)=>{const image=document.createElement('img');image.src=src;image.alt=(data.title||'Traveler experience')+' photo '+(index+1);image.loading=index?'lazy':'eager';gallery.appendChild(image);});modalField('title').textContent=data.title||'';modalField('meta').textContent=[data.destination,data.trip_type].filter(Boolean).join(' · ');modalField('rating').innerHTML='<span>'+'★'.repeat(Math.max(1,Math.min(5,data.rating||5)))+'</span> '+(data.rating||5)+'.0';modalField('story').textContent=data.story||'';modalField('traveler').textContent=data.full_name||'Traveler';modalField('country').textContent=data.country||'—';modalField('destination').textContent=data.destination||'—';modalField('type').textContent=data.trip_type||'—';modalField('date').textContent=data.trip_date||data.published_date||'—';modal.hidden=false;modal.setAttribute('aria-hidden','false');document.body.classList.add('modal-open');modal.querySelector('.experience-modal__dialog').focus();}
  function closeStory(){if(!modal||modal.hidden)return;modal.hidden=true;modal.setAttribute('aria-hidden','true');document.body.classList.remove('modal-open');trigger?.focus();}
  document.querySelectorAll('[data-experience-card]').forEach(card=>card.querySelectorAll('[data-open-story]').forEach(button=>button.addEventListener('click',event=>{event.stopPropagation();openStory(card,button);})));
  if (modal) {
      modal.querySelectorAll('[data-close-experience-modal]').forEach(node=>node.addEventListener('click',closeStory));
      modal.querySelector('[data-share-story]')?.addEventListener('click',async event=>{const button=event.currentTarget;try{if(navigator.share)await navigator.share({title:currentStoryTitle,text:'Read this Vandila Tours traveler story',url:location.href});else{await navigator.clipboard.writeText(location.href);button.innerHTML='<i class="fas fa-check"></i> Link copied';setTimeout(()=>button.innerHTML='<i class="fas fa-share-nodes"></i> Share this story',1800);}}catch(error){}});
  }
  document.addEventListener('keydown',event=>{if(event.key==='Escape')closeStory();if(event.key==='Tab'&&modal&&!modal.hidden){const focusable=Array.from(modal.querySelectorAll('button,[href],input,select,textarea,[tabindex]:not([tabindex="-1"])')).filter(node=>!node.disabled);if(!focusable.length)return;const first=focusable[0],last=focusable[focusable.length-1];if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}}});

  const featuredSlider = document.querySelector('[data-featured-slider]');
  const featuredDots = document.querySelectorAll('[data-featured-dot]');

  if (featuredSlider && featuredDots.length > 0) {
    const slideWidth = () => featuredSlider.clientWidth + 20; // width + gap
    let currentIndex = 0;
    
    let autoSlide = setInterval(() => {
      currentIndex = (currentIndex + 1) % featuredDots.length;
      featuredSlider.scrollTo({ left: currentIndex * slideWidth(), behavior: 'smooth' });
    }, 5000);

    featuredSlider.addEventListener('scroll', () => {
      const index = Math.round(featuredSlider.scrollLeft / slideWidth());
      currentIndex = index;
      featuredDots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
    });

    featuredDots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        clearInterval(autoSlide);
        currentIndex = index;
        featuredSlider.scrollTo({ left: currentIndex * slideWidth(), behavior: 'smooth' });
        autoSlide = setInterval(() => {
          currentIndex = (currentIndex + 1) % featuredDots.length;
          featuredSlider.scrollTo({ left: currentIndex * slideWidth(), behavior: 'smooth' });
        }, 5000);
      });
    });
    
    ['mouseenter', 'touchstart'].forEach(evt => featuredSlider.addEventListener(evt, () => clearInterval(autoSlide)));
    ['mouseleave', 'touchend'].forEach(evt => featuredSlider.addEventListener(evt, () => {
      clearInterval(autoSlide);
      autoSlide = setInterval(() => {
        currentIndex = (currentIndex + 1) % featuredDots.length;
        featuredSlider.scrollTo({ left: currentIndex * slideWidth(), behavior: 'smooth' });
      }, 5000);
    }));
  }
})();
