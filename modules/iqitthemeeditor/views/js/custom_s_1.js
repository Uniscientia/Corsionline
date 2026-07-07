 // === BLOG DINAMICO - WP REST API mondoistruzione.it ===
(function loadBlog() {
  var grid = document.getElementById('blog-grid');
  var loader = document.getElementById('blog-load');
  if (!grid) return;

  function stripHtml(html) {
    var tmp = document.createElement('div');
    tmp.innerHTML = html;
    var text = tmp.textContent || tmp.innerText || '';
    // Rimuovi shortcode WordPress tipo [vc_row]...[/vc_row]
    text = text.replace(/\[\/?\w+[^\]]*\]/gi, ' ');
    // Rimuovi tag HTML
    text = text.replace(/]+>/g, ' ');
    text = text.replace(/\s+/g, ' ').trim();
    return text;
  }

  function formatDate(dateStr) {
    var d = new Date(dateStr);
    return d.toLocaleDateString('it-IT', {day: '2-digit', month: 'long', year: 'numeric'});
  }

  function buildCards(posts, mediaMap, catMap) {
    grid.innerHTML = '';
    if (loader) loader.style.display = 'none';
    posts.forEach(function(post) {
      var imgUrl = mediaMap[post.featured_media] || '';
      var cats = (post.categories || []).map(function(id) { return catMap[id] || ''; }).filter(Boolean);
      var catLabel = cats[0] || 'Articolo';
      var title = post.title && post.title.rendered ? stripHtml(post.title.rendered) : '';
      var excerpt = post.excerpt && post.excerpt.rendered ? stripHtml(post.excerpt.rendered) : '';
      if (excerpt.length > 160) excerpt = excerpt.substring(0, 160) + '...';
      var date = formatDate(post.date);
      var link = post.link || '#';

      var card = document.createElement('div');
      card.className = 'bc';
      card.innerHTML =
        (imgUrl ? '<img src="' + imgUrl + '" alt="" loading="lazy" style="width:100%;height:185px;object-fit:cover;">' : '') +
        '<div class="bcb">' +
        '<div class="bcc">' + catLabel.toUpperCase() + '</div>' +
        '<p class="bct">' + title + '</p>' +
        '<div class="bcd">' + date + '</div>' +
        '<div class="bce">' + excerpt + '</div>' +
        '<a class="bcl" href="' + link + '" target="_blank">Leggi articolo →</a>' +
        '</div>';
      grid.appendChild(card);
    });
  }

  function doLoad() {
    var apiBase = 'https://mondoistruzione.it/wp-json/wp/v2/';
    fetch(apiBase + 'posts?per_page=10&_embed=false')
      .then(function(r) { return r.json(); })
      .then(function(posts) {
        var mediaIds = posts.map(function(p) { return p.featured_media; }).filter(Boolean);
        var catIds = [];
        posts.forEach(function(p) { (p.categories || []).forEach(function(c) { catIds.push(c); }); });
        catIds = [...new Set(catIds)];

        var mediaPromise = mediaIds.length
          ? fetch(apiBase + 'media?include=' + mediaIds.join(',') + '&per_page=100').then(function(r) { return r.json(); })
          : Promise.resolve([]);
        var catPromise = catIds.length
          ? fetch(apiBase + 'categories?include=' + catIds.join(',') + '&per_page=100').then(function(r) { return r.json(); })
          : Promise.resolve([]);

        return Promise.all([mediaPromise, catPromise]).then(function(results) {
          var mediaMap = {};
          (results[0] || []).forEach(function(m) {
            mediaMap[m.id] = m.source_url || (m.media_details && m.media_details.sizes && m.media_details.sizes.medium && m.media_details.sizes.medium.source_url) || '';
          });
          var catMap = {};
          (results[1] || []).forEach(function(c) { catMap[c.id] = c.name; });
          buildCards(posts, mediaMap, catMap);
        });
      })
      .catch(function(err) {
        if (loader) loader.textContent = 'Errore nel caricamento degli articoli.';
        console.error('Blog load error:', err);
      });
  }

  // Delay per attendere il vecchio script
  setTimeout(doLoad, 600);
})();
// === FINE BLOG DINAMICO ===

// Inserisce sottotitolo nella pagina blog
(function insertBlogSubtitle() {
  function doInsert() {
    if (window.location.pathname.indexOf('/content/') === -1) return;
    if (document.getElementById('blog-subtitle')) return;
    var h1 = document.querySelector('h1.page-title, h1');
    if (!h1) { setTimeout(doInsert, 200); return; }
    var sub = document.createElement('p');
    sub.id = 'blog-subtitle';
    sub.innerHTML = 'Aggiornamenti, guide e approfondimenti su scuola, universit\u00e0 e certificazioni';
    h1.parentNode.insertBefore(sub, h1.nextSibling);
  }
  setTimeout(doInsert, 100);
})();

// === SEZIONE BLOG IN HOMEPAGE ===
(function loadHomeBlog() {
  var p = window.location.pathname;
  if (p !== '/' && p !== '/it/' && !p.match(/^\/index\.php/)) return;

  function strip(html) {
    var d = document.createElement('div');
    d.innerHTML = html;
    return (d.textContent||d.innerText||'').replace(/\[\/?\w+[^\]]*\]/gi,' ').replace(/\s+/g,' ').trim();
  }

  function build(posts, mmap, cmap) {
    var s = document.getElementById('home-blog-section');
    if (!s) { s = document.createElement('div'); s.id = 'home-blog-section'; }
    var h = 'Dal Blog Formazione &amp; IstruzioneAggiornamenti su scuola, universit\u00e0 e certificazioni';
    posts.slice(0,3).forEach(function(p) {
      var img = mmap[p.featured_media]||'';
      var cat = ((p.categories||[]).map(function(id){return cmap[id]||'';}).filter(Boolean)[0])||'Articolo';
      var title = strip(p.title&&p.title.rendered?p.title.rendered:'');
      var exc = strip(p.excerpt&&p.excerpt.rendered?p.excerpt.rendered:'');
      if(exc.length>120) exc = exc.substring(0,120)+'...';
      h += ''+(img?'':'')+''+cat+''+title+''+exc+'Leggi articolo \u2192';
    });
    h += 'Vai al Blog \u2192';
    s.innerHTML = h;
    var main = document.getElementById('main-page-content')||document.querySelector('#main,main');
    if (main && !main.contains(s)) main.appendChild(s);
  }

  function doLoad() {
    var api = 'https://mondoistruzione.it/wp-json/wp/v2/';
    fetch(api+'posts?per_page=3').then(function(r){return r.json();}).then(function(posts) {
      var mids = posts.map(function(p){return p.featured_media;}).filter(Boolean);
      var cids = [...new Set(posts.reduce(function(a,p){return a.concat(p.categories||[]);},[])) ];
      var mp = mids.length?fetch(api+'media?include='+mids.join(',')+'&per_page=10').then(function(r){return r.json();}):Promise.resolve([]);
      var cp = cids.length?fetch(api+'categories?include='+cids.join(',')+'&per_page=20').then(function(r){return r.json();}):Promise.resolve([]);
      Promise.all([mp,cp]).then(function(res) {
        var mm={};(res[0]||[]).forEach(function(m){mm[m.id]=m.source_url||'';});
        var cm={};(res[1]||[]).forEach(function(c){cm[c.id]=c.name;});
        build(posts,mm,cm);
      });
    }).catch(function(e){console.warn('HomeBlog:',e);});
  }
  setTimeout(doLoad, 900);
})();
// === FINE SEZIONE BLOG IN HOMEPAGE ===