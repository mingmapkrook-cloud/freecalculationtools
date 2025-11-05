<style>
.bmi-pro { background:#fff; border-radius:16px; transition:transform .25s ease, box-shadow .25s ease; }
.bmi-pro:hover { transform: translateY(-2px); }

.bmi-btn{
  background-color:#086ad838; color:#086AD8; border:2px solid #086AD8;
  font-weight:600; border-radius:10px; transition:all .25s ease;
}
.bmi-btn:hover{ background-color:#086ad859; color:#fff; }

#bmiSummary { color:#111; }
#bmiBadge { background:#e9f2ff; color:#086AD8; border:1px solid #086AD8; }

.bmi-scale-wrap { width:100%; }
.bmi-scale {
  position:relative; height:16px; border-radius:10px; overflow:hidden;
  background:#f1f5f9; /* fallback */
}
.bmi-seg { position:absolute; top:0; bottom:0; }
.seg-under { background:#ffe8a1; }   /* underweight */
.seg-normal{ background:#d4edda; }   /* normal */
.seg-over  { background:#fff3cd; }   /* overweight */
.seg-obese { background:#f8d7da; }   /* obesity  */
.bmi-pointer{
  position:absolute; top:-6px; width:0; height:0; border-left:6px solid transparent;
  border-right:6px solid transparent; border-bottom:12px solid #086AD8; transform:translateX(-50%);
}

.bmi-ticks { position:relative; height:18px; margin-top:4px; }
.bmi-ticks .tick{
  position:absolute; top:0; width:1px; height:12px; background:#64748b;
}
.bmi-ticks .tick-label{
  position:absolute; top:12px; transform:translateX(-50%); font-size:.78rem; color:#6b7280;
}

.bmi-tile{
  background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; height:100%;
}
.bmi-tk{ font-size:.9rem; color:#475569; }
.bmi-tv{ font-size:1.4rem; font-weight:700; color:#0f172a; }
.bmi-sub{ font-size:.8rem; color:#64748b; }

@media (max-width:576px){
  .bmi-tv{ font-size:1.25rem; }
  .bmi-ticks .tick-label{ font-size:.7rem; }
}
select#bmiGender {
    height: 39px;
}
</style>

<script>
(function(){
  const $ = (id) => document.getElementById(id);

  // Scale configuration
  const MIN = 16, MAX = 40;
  const CUTS = [16, 17, 18.5, 25, 30, 35, 40]; // ticks/labels

  function clamp(v, lo, hi){ return Math.max(lo, Math.min(hi, v)); }

  function bmiCalc(kg, cm){
    const m = cm / 100;
    return kg / (m*m);
  }
  function idealWeightRange(cm){
    const m = cm / 100;
    return [18.5 * m * m, 25 * m * m];
  }
  function bmiCategory(bmi){
    if (bmi < 18.5) return ['Normal range: 18.5–25', 'Underweight', 'bmi-under'];
    if (bmi < 25)   return ['Normal range: 18.5–25', 'Normal', 'bmi-normal'];
    if (bmi < 30)   return ['Normal range: 18.5–25', 'Overweight', 'bmi-over'];
    return ['Normal range: 18.5–25', 'Obesity', 'bmi-obese'];
  }

  // Prepare scale segments and ticks
  function layoutScale(){
    const total = MAX - MIN;
    const underW = 18.5 - MIN;
    const normalW = 25 - 18.5;
    const overW   = 30 - 25;
    const obeseW  = MAX - 30;

    // Set segment widths
    $('segUnder').style.left = '0%';
    $('segUnder').style.width = (underW/total*100) + '%';

    $('segNormal').style.left = (underW/total*100) + '%';
    $('segNormal').style.width = (normalW/total*100) + '%';

    $('segOver').style.left = ((underW+normalW)/total*100) + '%';
    $('segOver').style.width = (overW/total*100) + '%';

    $('segObese').style.left = ((underW+normalW+overW)/total*100) + '%';
    $('segObese').style.width = (obeseW/total*100) + '%';

    // Render ticks + labels
    const ticksWrap = $('bmiTicks');
    ticksWrap.innerHTML = '';
    CUTS.forEach(v=>{
      const pct = ((v - MIN) / total) * 100;
      const t = document.createElement('div');
      t.className = 'tick';
      t.style.left = pct + '%';
      ticksWrap.appendChild(t);

      const lab = document.createElement('div');
      lab.className = 'tick-label';
      lab.style.left = pct + '%';
      lab.textContent = String(v);
      ticksWrap.appendChild(lab);
    });
  }

  function compute(){
    const age = parseFloat($('bmiAge').value);
    const gender = $('bmiGender').value;
    const h = parseFloat($('bmiHeight').value);
    const w = parseFloat($('bmiWeight').value);

    const summary = $('bmiSummary');
    const badge = $('bmiBadge');
    const value = $('bmiValue');
    const healthyWeight = $('bmiHealthyWeight');
    const primeEl = $('bmiPrime');
    const piEl = $('bmiPi');
    const pointer = $('bmiPointer');

    // Basic validations
    if (!age || age < 2 || age > 120) {
      summary.innerHTML = "<span style='color:red;'>Please enter an age between 2 and 120.</span>";
      return;
    }
    if (!h || h < 30 || h > 260) {
      summary.innerHTML = "<span style='color:red;'>Please enter a valid height in cm (30–260).</span>";
      return;
    }
    if (!w || w < 5 || w > 400) {
      summary.innerHTML = "<span style='color:red;'>Please enter a valid weight in kg (5–400).</span>";
      return;
    }

    const bmi = bmiCalc(w, h);
    const bmiRounded = +(bmi.toFixed(1));
    const [normText, label] = bmiCategory(bmi);

    // Update summary line: "BMI = 20.1 kg/m2   (Normal)"
    summary.textContent = `BMI = ${bmiRounded} kg/m²   (${label})`;
    badge.textContent = `${age} • ${gender.charAt(0).toUpperCase() + gender.slice(1)}`;

    // Scale pointer position
    const percent = ((clamp(bmi, MIN, MAX) - MIN) / (MAX - MIN)) * 100;
    pointer.style.left = percent + '%';

    // Values
    value.textContent = bmiRounded;

    // Healthy weight for height (18.5–25)
    const [minW, maxW] = idealWeightRange(h);
    // display with one decimal, but if near integer, show without .0
    const fmt = (x) => Number.isInteger(+x.toFixed(1)) ? (+x.toFixed(0)) : (+x.toFixed(1));
    healthyWeight.textContent = `${fmt(minW)} – ${fmt(maxW)}`;

    // BMI Prime (BMI/25)
    const prime = bmi / 25;
    primeEl.textContent = (prime).toFixed(2);

    // Ponderal Index = weight / height^3 (m)
    const m = h/100;
    const pi = w / (m*m*m);
    piEl.textContent = (pi).toFixed(1);
  }

  // Copy / Save result
  function copyResult(){
    const txt = (() => {
      const val = $('bmiValue').textContent || '-';
      const range = $('bmiRange').textContent || '18.5 – 25';
      const hw = $('bmiHealthyWeight').textContent || '-';
      const prime = $('bmiPrime').textContent || '-';
      const pi = $('bmiPi').textContent || '-';
      const summary = $('bmiSummary').textContent || 'Result';
      return `${summary}
Healthy BMI range: ${range} kg/m²
Healthy weight for the height: ${hw} kg
BMI Prime: ${prime}
Ponderal Index: ${pi} kg/m³`;
    })();

    navigator.clipboard.writeText(txt).then(()=>{
      const btn = $('bmiCopy');
      const old = btn.textContent;
      btn.textContent = 'Copied!';
      setTimeout(()=>btn.textContent = old, 1200);
    });
  }

  // Init
  layoutScale();
  $('bmiCalculate').addEventListener('click', compute);
  $('bmiCopy').addEventListener('click', copyResult);

  // Optional: compute once on load for defaults
  compute();
})();
</script>
