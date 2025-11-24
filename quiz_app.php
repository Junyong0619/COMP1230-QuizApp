<?php
// COMP1230 – Assignment 1
// Categorized Quiz Application

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Quiz data stored in a multidimensional associative array
$quizData = [
    'Hip-hop production' => [
        [
            'q' => 'You’re programming drums in a DAW. Which tools are built for sequencing?',
            'options' => ['Piano roll grid','Graphic EQ view','Step sequencer lane','Limiter control'],
            'answerSet' => ['Piano roll grid','Step sequencer lane']
        ],
        [
            'q' => 'In sampling workflows, which statements are true?',
            'options' => [
                'Time-stretching aligns samples to tempo',
                '“Chopping” means slicing & re-ordering',
                'Turntables are mandatory for all sampling',
                'Sampling always breaks copyright'
            ],
            'answerSet' => [
                'Time-stretching aligns samples to tempo',
                '“Chopping” means slicing & re-ordering'
            ]
        ],
        [
            'q' => 'Which processor manages dynamic range peaks?',
            'options' => ['Compressor','Chorus','Bitcrusher','Flanger'],
            'answerSet' => ['Compressor']
        ],
    ],
    'Korean stews' => [
        [
            'q' => 'Kimchi-jjigae builds flavor using which items?',
            'options' => ['Ripened kimchi','Anchovy-kelp stock only','Pork or tuna','Vinegar base'],
            'answerSet' => ['Ripened kimchi','Pork or tuna']
        ],
        [
            'q' => 'Match stew and base correctly.',
            'options' => [
                'Doenjang-jjigae → soybean paste base',
                'Sundubu-jjigae → soft tofu + spicy broth',
                'Budae-jjigae → vinegar base',
                'Gochujang-jjigae → chili paste base'
            ],
            'answerSet' => [
                'Doenjang-jjigae → soybean paste base',
                'Sundubu-jjigae → soft tofu + spicy broth',
                'Gochujang-jjigae → chili paste base'
            ]
        ],
        [
            'q' => 'Which base is least traditional?',
            'options' => ['Anchovy-kelp stock','Beef bone broth','Tomato purée','Chicken stock'],
            'answerSet' => ['Tomato purée']
        ],
    ],
    'Fitness' => [
        [
            'q' => 'Pick vertical pulling movements.',
            'options' => ['Lat pulldown','Barbell row','Pull-up','Face pull'],
            'answerSet' => ['Lat pulldown','Pull-up']
        ],
        [
            'q' => 'Which cues support proper squats?',
            'options' => [
                'Tripod foot pressure',
                'Over-arch the lower back',
                'Neutral spine, open chest',
                'Let knees cave in'
            ],
            'answerSet' => ['Tripod foot pressure','Neutral spine, open chest']
        ],
        [
            'q' => 'Classic push-day chest exercise?',
            'options' => ['Bench press','Romanian deadlift','Leg curl','Calf raise'],
            'answerSet' => ['Bench press']
        ],
    ],
];

function renderHeader($title='Categorized Quiz'){
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
    echo '<title>'.h($title).'</title>';
    echo '<style>
  body{font-family:Arial, sans-serif; padding:24px;}
  .panel{border:1px solid #ddd; border-radius:12px; padding:18px; max-width:860px;}
  .btn{padding:10px 16px; border-radius:10px; border:1px solid #444; background:#f4f4f4; cursor:pointer;}
  .msg{padding:10px 14px; border-radius:10px; margin:12px 0; display:inline-block}
  .msg.success{background:#e6f7ea; border:1px solid #5cb85c}
  .msg.error{background:#ffecec; border:1px solid #d9534f}
  ul.answers{list-style:none; padding-left:0}
  ul.answers li{padding:6px 8px; border-radius:8px; margin:6px 0;}
  .correct{background:#e6f7ea; outline:2px solid #5cb85c}
  .wrong{background:#ffecec; outline:2px solid #d9534f}
  .neutral{background:#f8f8f8; outline:1px dashed #ccc}
  .hint{color:#c62828; margin-top:8px;}
  </style></head><body><h1>'.h($title).'</h1><div class="panel">';
}
function renderFooterWithSource(){
    echo '</div><hr><h3>Source Code</h3>';
    show_source(__FILE__); // Requirement: show source only after quiz completion
    echo '</body></html>';
}
function renderFooter(){ echo '</div></body></html>'; }
function flash($fb){
    if(!$fb) return;
    echo '<div class="msg '.h($fb['type']).'">'.h($fb['text']).'</div>';
}

function renderCategoryForm($cats){
    echo '<form id="form-category" method="POST">';
    echo '<label><strong>Choose a Category</strong></label><br>';
    echo '<select id="category" name="category">';
    echo '<option value="">-- Pick One --</option>';
    foreach($cats as $c){ echo '<option value="'.h($c).'">'.h($c).'</option>'; }
    echo '</select><div id="catHint" class="hint" style="display:none;">Please choose one category.</div>';
    echo '<input type="hidden" name="action" value="choose">';
    echo '<br><button class="btn" type="submit">Let’s Go!</button></form>';
    // JS validation prevents empty category submission
    echo '<script>
  var f=document.getElementById("form-category");
  if(f)f.addEventListener("submit",function(e){
    var s=document.getElementById("category"),h=document.getElementById("catHint");
    if(!s.value.trim()){e.preventDefault();h.style.display="block";}else h.style.display="none";
  });
  </script>';
}

function renderQuestion($cat,$idx,$q){
    // Random question retrieved; user must select at least one answer
    $n = count($q['answerSet']);
    $opts = $q['options']; shuffle($opts);
    echo '<h2>'.h($cat).'</h2><p><strong>'.h($q['q']).'</strong></p>';
    echo '<p><small>There are '.h($n).' correct choice'.($n>1?'s':'').'.</small></p>';
    echo '<form id="form-answer" method="POST"><ul class="answers">';
    foreach($opts as $o){
        echo '<li class="neutral"><label><input type="checkbox" name="answers[]" value="'.h($o).'"> '.h($o).'</label></li>';
    }
    echo '</ul><div id="ansHint" class="hint" style="display:none;">Select at least one option.</div>';
    echo '<input type="hidden" name="action" value="submit">';
    echo '<input type="hidden" name="category" value="'.h($cat).'">';
    echo '<input type="hidden" name="qIndex" value="'.h($idx).'">';
    echo '<button class="btn" type="submit">Submit</button></form>';
    echo '<script>
  var f=document.getElementById("form-answer");
  if(f)f.addEventListener("submit",function(e){
    var c=f.querySelectorAll("input[type=checkbox]"),h=document.getElementById("ansHint");
    var any=false; for(var i=0;i<c.length;i++){if(c[i].checked){any=true;break;}}
    if(!any){e.preventDefault();h.style.display="block";}else h.style.display="none";
  });
  </script>';
}

function renderOutcome($cat,$q,$sel,$fb){
    flash($fb);
    // array_diff compares selections to expected answers
    echo '<h2>'.h($cat).'</h2><p><strong>'.h($q['q']).'</strong></p><ul class="answers">';
    foreach($q['options'] as $o){
        $ok=in_array($o,$q['answerSet']); $ch=in_array($o,$sel);
        $cls=$ok?'correct':($ch?'wrong':'neutral');
        echo '<li class="'.$cls.'"><label><input type="checkbox" disabled '.($ch?'checked':'').'> '.h($o);
        if($ok) echo ' <small>(correct)</small>';
        if($ch&&!$ok) echo ' <small>(your pick)</small>';
        echo '</label></li>';
    }
    echo '</ul><form method="POST"><input type="hidden" name="action" value="choose">';
    echo '<input type="hidden" name="category" value="'.h($cat).'">';
    echo '<button class="btn">Try Another</button></form>';
    echo ' <button class="btn" onclick="location.href=location.pathname">Restart</button>';
}

// Main control flow
$step='choose'; $fb=null; $pickedCategory=''; $questionIndex=null; $chosenOptions=array();

if($_SERVER['REQUEST_METHOD']==='POST'){
    $a = isset($_POST['action']) ? $_POST['action'] : '';
    if($a==='choose'){
        $pickedCategory = isset($_POST['category']) ? $_POST['category'] : '';
        if($pickedCategory!=='' && isset($quizData[$pickedCategory])){
            $max = count($quizData[$pickedCategory]) - 1;
            $questionIndex = rand(0, $max);
            $step='question';
        } else $fb=array('type'=>'error','text'=>'Please select a valid category.');
    }
    if($a==='submit'){
        $pickedCategory = isset($_POST['category']) ? $_POST['category'] : '';
        $questionIndex = isset($_POST['qIndex']) ? (int)$_POST['qIndex'] : -1;
        $chosenOptions = isset($_POST['answers']) ? $_POST['answers'] : array();
        if($pickedCategory==='' || !isset($quizData[$pickedCategory]) || !isset($quizData[$pickedCategory][$questionIndex])) $step='choose';
        else{
            $q = $quizData[$pickedCategory][$questionIndex];
            $miss = array_diff($q['answerSet'],$chosenOptions);
            $extra = array_diff($chosenOptions,$q['answerSet']);
            $ok = (count($miss)===0 && count($extra)===0);
            $fb = $ok ? array('type'=>'success','text'=>'Nice job!') : array('type'=>'error','text'=>'Give it another shot!');
            $step='outcome';
        }
    }
}

renderHeader();
if($step==='choose'){
    flash($fb); renderCategoryForm(array_keys($quizData)); renderFooter(); exit;
}
if($step==='question'){
    $q = $quizData[$pickedCategory][$questionIndex]; renderQuestion($pickedCategory,$questionIndex,$q); renderFooter(); exit;
}
if($step==='outcome'){
    $q = $quizData[$pickedCategory][$questionIndex]; renderOutcome($pickedCategory,$q,$chosenOptions,$fb); renderFooterWithSource(); exit;
}
?>
