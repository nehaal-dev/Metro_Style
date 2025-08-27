// Simple countdown till today 11:59:59 PM
(function(){
    const timerEl = document.getElementById('dealTimer');
    if(!timerEl) return;
    function pad(n){ return n<10?'0'+n:n; }
    function tick(){
      const now = new Date();
      const end = new Date();
      end.setHours(23,59,59,999);
      let diff = end - now;
      if(diff < 0) diff = 0;
      const h = Math.floor(diff/36e5), m = Math.floor(diff%36e5/6e4), s = Math.floor(diff%6e4/1e3);
      timerEl.textContent = `${pad(h)}:${pad(m)}:${pad(s)}`;
    }
    tick(); setInterval(tick, 1000);
  })();