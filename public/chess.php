<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Minimal Chess</title>
<style>
  :root{--a:#eee;--b:#769656;--sel:#f6f669;--hint:#e8e86a}
  body{margin:0;display:grid;place-items:center;min-height:100svh;font:16px/1.3 system-ui,Segoe UI,Arial,sans-serif;background:#111;color:#fff}
  .wrap{display:grid;gap:.75rem;align-items:start}
  #board{display:grid;grid-template-columns:repeat(8,min(10vmin,64px));grid-auto-rows:min(10vmin,64px);border:6px solid #333;box-shadow:0 10px 30px #0008;border-radius:12px;overflow:hidden}
  .sq{display:grid;place-items:center;font-size:clamp(28px,7vmin,44px);user-select:none;cursor:pointer}
  .light{background:var(--a)} .dark{background:var(--b)}
  .sel{outline:4px solid var(--sel)} .hint{box-shadow:inset 0 0 0 6px var(--hint)}
  .hud{display:flex;gap:.5rem;flex-wrap:wrap;align-items:center}
  button{background:#1f6feb;color:#fff;border:none;padding:.6rem 1rem;border-radius:10px;font-weight:600;cursor:pointer}
  button:hover{filter:brightness(1.1)}
  .tag{padding:.4rem .7rem;border-radius:999px;background:#222;border:1px solid #333}
</style>
</head>
<body>
  <div class="wrap">
    <div class="hud">
      <span class="tag" id="turn">Turn: White</span>
      <span class="tag" id="status">Ready</span>
      <button id="reset">Reset</button>
    </div>
    <div id="board"></div>
  </div>
<script>
// --- Minimal Chess (no castling / en passant; promotion->Queen) ---
// Pieces are unicode; uppercase = White, lowercase = Black
// Board is 8x8 [r][c], r=0 top (Black side), c=0 left (a8)
const U = {K:'\u2654',Q:'\u2655',R:'\u2656',B:'\u2657',N:'\u2658',P:'\u2659',
           k:'\u265A',q:'\u265B',r:'\u265C',b:'\u265D',n:'\u265E',p:'\u265F'};
const start = [
  ['r','n','b','q','k','b','n','r'],
  ['p','p','p','p','p','p','p','p'],
  ['','','','','','','',''],
  ['','','','','','','',''],
  ['','','','','','','',''],
  ['','','','','','','',''],
  ['P','P','P','P','P','P','P','P'],
  ['R','N','B','Q','K','B','N','R']
];
let B = start.map(r=>r.slice());
let turn = 'w', sel=null, hints=[];
const board = document.getElementById('board');
const tEl = document.getElementById('turn');
const sEl = document.getElementById('status');

function draw(){
  board.innerHTML='';
  for(let r=0;r<8;r++) for(let c=0;c<8;c++){
    const d=document.createElement('div');
    d.className='sq '+(((r+c)&1)?'dark':'light');
    d.dataset.r=r; d.dataset.c=c;
    const p=B[r][c]; if(p) d.textContent=U[p];
    if(sel && sel.r==r && sel.c==c) d.classList.add('sel');
    if(hints.some(h=>h.r==r&&h.c==c)) d.classList.add('hint');
    d.onclick=()=>clickSq(r,c);
    board.appendChild(d);
  }
  tEl.textContent='Turn: '+(turn==='w'?'White':'Black');
}
const inB=(r,c)=>r>=0&&r<8&&c>=0&&c<8;
const col=p=>p?(/[A-Z]/.test(p)?'w':'b'):null;
const clone=bb=>bb.map(r=>r.slice());
function kingPos(bb,color){
  for(let r=0;r<8;r++) for(let c=0;c<8;c++) if(bb[r][c]===(color==='w'?'K':'k')) return {r,c};
}
function attacks(bb, r, c){
  // squares attacked by piece at r,c (ignores pins)
  const p=bb[r][c]; if(!p) return [];
  const C=col(p), s = C==='w'?1:-1, L=[]; // s used by pawns (white moves up from bottom)
  const add=(rr,cc)=>{ if(inB(rr,cc)) L.push({r:rr,c:cc}); }
  const ray=(dr,dc)=>{ let rr=r+dr, cc=c+dc; while(inB(rr,cc)){ L.push({r:rr,c:cc}); if(bb[rr][cc]) break; rr+=dr; cc+=dc; } };
  switch(p.toLowerCase()){
    case 'p': add(r+s, c-1); add(r+s, c+1); break;
    case 'n': [[-2,-1],[-2,1],[-1,-2],[-1,2],[1,-2],[1,2],[2,-1],[2,1]].forEach(d=>add(r+d[0],c+d[1])); break;
    case 'b': [[1,1],[1,-1],[-1,1],[-1,-1]].forEach(d=>ray(d[0],d[1])); break;
    case 'r': [[1,0],[-1,0],[0,1],[0,-1]].forEach(d=>ray(d[0],d[1])); break;
    case 'q': [[1,0],[-1,0],[0,1],[0,-1],[1,1],[1,-1],[-1,1],[-1,-1]].forEach(d=>ray(d[0],d[1])); break;
    case 'k': for(let dr=-1;dr<=1;dr++) for(let dc=-1;dc<=1;dc++) if(dr||dc) add(r+dr,c+dc); break;
  }
  return L;
}
function isInCheck(bb,color){
  const k=kingPos(bb,color); if(!k) return false;
  for(let r=0;r<8;r++) for(let c=0;c<8;c++){
    const p=bb[r][c]; if(!p||col(p)===color) continue;
    const A=attacks(bb,r,c);
    for(const a of A){
      // pawns attack differently already encoded in attacks()
      if(a.r===k.r && a.c===k.c) return true;
    }
  }
  return false;
}
function legalMoves(bb, r, c){
  const p=bb[r][c]; if(!p) return [];
  const C=col(p), s=C==='w'?-1:1; // direction of forward (white moves to lower r index)
  const M=[]; const occ=(rr,cc)=>bb[rr][cc];
  const add=(rr,cc)=>{ if(!inB(rr,cc)) return; const q=occ(rr,cc); if(!q||col(q)!==C) M.push({r:rr,c:cc}); };
  const slide=(dirs)=>{
    for(const [dr,dc] of dirs){ let rr=r+dr, cc=c+dc; while(inB(rr,cc)){
      const q=occ(rr,cc); if(!q){ M.push({r:rr,c:cc}); } else { if(col(q)!==C) M.push({r:rr,c:cc}); break; }
      rr+=dr; cc+=dc;
    } }
  }
  switch(p.toLowerCase()){
    case 'p': {
      const rr=r+s; if(inB(rr,c) && !occ(rr,c)){
        M.push({r:rr,c});
        const startRow = (C==='w'?6:1); const rr2=r+2*s; if(r===startRow && !occ(rr2,c)) M.push({r:rr2,c});
      }
      [[s,-1],[s,1]].forEach(([dr,dc])=>{ const rr=r+dr, cc=c+dc; if(inB(rr,cc)&&occ(rr,cc)&&col(occ(rr,cc))!==C) M.push({r:rr,c:cc}); });
      break; }
    case 'n': [[-2,-1],[-2,1],[-1,-2],[-1,2],[1,-2],[1,2],[2,-1],[2,1]].forEach(d=>add(r+d[0],c+d[1])); break;
    case 'b': slide([[1,1],[1,-1],[-1,1],[-1,-1]]); break;
    case 'r': slide([[1,0],[-1,0],[0,1],[0,-1]]); break;
    case 'q': slide([[1,0],[-1,0],[0,1],[0,-1],[1,1],[1,-1],[-1,1],[-1,-1]]); break;
    case 'k': for(let dr=-1;dr<=1;dr++) for(let dc=-1;dc<=1;dc++) if(dr||dc) add(r+dr,c+dc); break;
  }
  // filter out moves that leave king in check
  return M.filter(m=>{
    const nb=clone(bb); const piece=nb[r][c]; const tgt=nb[m.r][m.c];
    nb[m.r][m.c]=piece; nb[r][c]='';
    // promotion
    if(piece==='P' && m.r===0) nb[m.r][m.c]='Q';
    if(piece==='p' && m.r===7) nb[m.r][m.c]='q';
    return !isInCheck(nb,C);
  });
}
function sideHasMoves(bb,color){
  for(let r=0;r<8;r++) for(let c=0;c<8;c++) if(bb[r][c]&&col(bb[r][c])===color){
    if(legalMoves(bb,r,c).length) return true;
  }
  return false;
}
function clickSq(r,c){
  const p=B[r][c];
  if(sel && hints.some(h=>h.r===r&&h.c===c)){
    // make move
    const piece=B[sel.r][sel.c];
    B[r][c]=piece; B[sel.r][sel.c]='';
    if(piece==='P' && r===0) B[r][c]='Q';
    if(piece==='p' && r===7) B[r][c]='q';
    sel=null; hints=[]; turn = (turn==='w'?'b':'w');
    postMove(); draw(); return;
  }
  // select piece if it's your turn
  if(p && col(p)===turn){ sel={r,c}; hints=legalMoves(B,r,c); sEl.textContent=hints.length?`Moves: ${hints.length}`:'No legal moves'; }
  else { sel=null; hints=[]; }
  draw();
}
function postMove(){
  const me=turn, opp=(turn==='w'?'b':'w');
  if(isInCheck(B,me)) sEl.textContent='Check!'; else sEl.textContent='';
  const has = sideHasMoves(B,me);
  if(!has){
    if(isInCheck(B,me)) sEl.textContent=(me==='w'?'White':'Black')+' is checkmated. '+(opp==='w'?'White':'Black')+' wins!';
    else sEl.textContent='Stalemate!';
  }
}

document.getElementById('reset').onclick=()=>{ B=start.map(r=>r.slice()); turn='w'; sel=null; hints=[]; sEl.textContent='Ready'; draw(); }
// init
for(let i=0;i<64;i++) board.appendChild(document.createElement('div')); // preserve layout before first draw
// build squares once to keep gc low
function buildBoard(){ board.innerHTML=''; for(let r=0;r<8;r++) for(let c=0;c<8;c++){ const d=document.createElement('div'); d.className='sq '+(((r+c)&1)?'dark':'light'); d.dataset.r=r; d.dataset.c=c; d.onclick=()=>clickSq(r,c); board.appendChild(d);} }
buildBoard(); draw();
</script>
</body>
</html>
