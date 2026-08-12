<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shadow Sword - Action Game</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    overflow:hidden;
    background:#050711;
    font-family:Arial,sans-serif;
    color:white;
}

/* GAME AREA */

#game{
    position:relative;
    width:100vw;
    height:100vh;
    overflow:hidden;

    background:
        radial-gradient(circle at 50% 30%,#27364f,#080b14 55%,#02030a);
}

/* STARS */

.star{
    position:absolute;
    width:3px;
    height:3px;
    background:white;
    border-radius:50%;
    opacity:.7;
}

/* MOON */

.moon{
    position:absolute;
    right:12%;
    top:10%;

    width:110px;
    height:110px;

    border-radius:50%;

    background:#e9f0ff;

    box-shadow:
        0 0 30px #9fbfff,
        0 0 80px #4c73ff55;
}

/* GROUND */

.ground{
    position:absolute;
    left:-10%;
    bottom:-30%;
    width:120%;
    height:65%;

    transform:rotate(-2deg);

    background:
        linear-gradient(#111827,#05070c);

    border-top:2px solid #36445d;

    box-shadow:0 -20px 80px #111c38;
}

/* GRID */

.ground::after{
    content:"";

    position:absolute;
    inset:0;

    background:
        linear-gradient(90deg,
        transparent 48%,
        #34445c 49%,
        transparent 50%),

        linear-gradient(
        #34445c 1px,
        transparent 1px);

    background-size:100px 100px;

    opacity:.25;

    transform:perspective(400px)
    rotateX(55deg);
}

/* PLAYER */

#player{

    position:absolute;

    left:50%;
    bottom:25%;

    width:70px;
    height:120px;

    transform:translateX(-50%);

    z-index:5;

    transition:.05s;
}

/* BODY */

.body{

    position:absolute;

    left:15px;
    bottom:20px;

    width:40px;
    height:65px;

    border-radius:15px 15px 8px 8px;

    background:
        linear-gradient(
        90deg,
        #151923,
        #536176,
        #11151e);

    border:2px solid #71809b;

    box-shadow:
        0 0 15px #607cff44;
}

/* HEAD */

.head{

    position:absolute;

    top:0;
    left:18px;

    width:35px;
    height:35px;

    border-radius:50%;

    background:#242b38;

    border:2px solid #77849b;
}

/* VISOR */

.head::after{

    content:"";

    position:absolute;

    left:4px;
    top:13px;

    width:25px;
    height:5px;

    background:#ff304f;

    box-shadow:0 0 12px #ff304f;
}

/* SWORD */

#sword{

    position:absolute;

    right:-40px;
    top:35px;

    width:12px;
    height:95px;

    transform-origin:bottom center;

    transform:rotate(-35deg);

    z-index:10;

    transition:.08s;

}

/* BLADE */

.blade{

    width:10px;
    height:75px;

    background:
        linear-gradient(
        90deg,
        #8795aa,
        #ffffff,
        #7c8ba1);

    border-radius:5px 5px 1px 1px;

    box-shadow:
        0 0 10px #9fc8ff,
        0 0 25px #5d9cff;

    clip-path:polygon(
        0 0,
        100% 0,
        100% 90%,
        50% 100%,
        0 90%
    );
}

/* GUARD */

.guard{

    width:45px;
    height:7px;

    background:#e4ae50;

    position:absolute;

    bottom:18px;
    left:-16px;

    box-shadow:0 0 10px #e4ae50;
}

/* HANDLE */

.handle{

    position:absolute;

    bottom:-20px;
    left:2px;

    width:8px;
    height:25px;

    background:#3b241c;

    border-radius:5px;
}

/* ENEMY */

.enemy{

    position:absolute;

    width:65px;
    height:100px;

    z-index:4;

}

/* ENEMY BODY */

.enemyBody{

    position:absolute;

    bottom:0;
    left:12px;

    width:42px;
    height:65px;

    background:
        linear-gradient(
        90deg,
        #210b12,
        #8c1e32,
        #18070c);

    border-radius:15px 15px 7px 7px;

    border:2px solid #d62f48;

    box-shadow:
        0 0 20px #ff304955;
}

/* ENEMY HEAD */

.enemyHead{

    position:absolute;

    left:17px;
    top:0;

    width:32px;
    height:32px;

    border-radius:50%;

    background:#17080d;

    border:2px solid #ff455b;

    box-shadow:0 0 12px #ff304f;
}

.enemyHead::after{

    content:"";

    position:absolute;

    left:4px;
    top:12px;

    width:20px;
    height:4px;

    background:#ff304f;

    box-shadow:0 0 10px red;
}

/* UI */

#ui{

    position:absolute;

    top:20px;
    left:25px;
    right:25px;

    display:flex;

    justify-content:space-between;

    z-index:20;
}

.card{

    padding:12px 20px;

    background:#070b14cc;

    border:1px solid #33415c;

    border-radius:10px;

    backdrop-filter:blur(10px);

    box-shadow:0 10px 30px #0008;
}

.label{

    font-size:10px;

    color:#8190a9;

    letter-spacing:2px;
}

.value{

    font-size:22px;

    font-weight:bold;

    color:#fff;
}

/* HEALTH */

.health{

    position:absolute;

    left:50%;
    transform:translateX(-50%);

    bottom:8%;

    width:300px;

    z-index:20;
}

.healthBar{

    height:12px;

    background:#1a202c;

    border-radius:20px;

    overflow:hidden;

    border:1px solid #3b4659;
}

#health{

    width:100%;
    height:100%;

    background:
        linear-gradient(
        90deg,
        #ff1f45,
        #ff714d);

    box-shadow:0 0 15px red;

    transition:.2s;
}

/* START SCREEN */

#startScreen{

    position:absolute;

    inset:0;

    z-index:50;

    display:flex;

    flex-direction:column;

    justify-content:center;

    align-items:center;

    background:#02040acc;

    backdrop-filter:blur(8px);

    text-align:center;
}

.title{

    font-size:65px;

    font-weight:bold;

    letter-spacing:10px;

    text-shadow:
        0 0 20px #ff304f,
        0 0 50px #ff304f66;
}

.subtitle{

    color:#9ca9bd;

    letter-spacing:5px;

    margin:10px;
}

button{

    margin-top:30px;

    padding:15px 35px;

    background:#ff304f;

    border:none;

    color:white;

    font-weight:bold;

    letter-spacing:3px;

    border-radius:5px;

    cursor:pointer;

    box-shadow:0 0 25px #ff304f66;
}

button:hover{

    background:#ff526a;

    transform:scale(1.05);
}

/* ATTACK */

.attack{

    animation:swordAttack .35s ease;
}

@keyframes swordAttack{

    0%{
        transform:rotate(-35deg);
    }

    40%{
        transform:rotate(-140deg);
    }

    70%{
        transform:rotate(55deg);
    }

    100%{
        transform:rotate(-35deg);
    }

}

/* DAMAGE */

.damage{

    animation:damage .2s;
}

@keyframes damage{

    50%{
        filter:brightness(3);
    }

}

/* GAME OVER */

#gameOver{

    position:absolute;

    inset:0;

    z-index:60;

    display:none;

    justify-content:center;

    align-items:center;

    flex-direction:column;

    background:#020307dd;
}

#gameOver h1{

    color:#ff304f;

    font-size:55px;

    letter-spacing:8px;

}

</style>
</head>

<body>

<div id="game">

    <div class="moon"></div>

    <!-- STARS -->

    <div class="star" style="left:10%;top:20%"></div>
    <div class="star" style="left:20%;top:12%"></div>
    <div class="star" style="left:35%;top:25%"></div>
    <div class="star" style="left:50%;top:10%"></div>
    <div class="star" style="left:70%;top:18%"></div>
    <div class="star" style="left:85%;top:30%"></div>
    <div class="star" style="left:60%;top:35%"></div>

    <div class="ground"></div>

    <!-- PLAYER -->

    <div id="player">

        <div class="head"></div>

        <div class="body"></div>

        <div id="sword">

            <div class="blade"></div>

            <div class="guard"></div>

            <div class="handle"></div>

        </div>

    </div>

    <!-- UI -->

    <div id="ui">

        <div class="card">

            <div class="label">SCORE</div>

            <div class="value" id="score">
                0000
            </div>

        </div>

        <div class="card">

            <div class="label">ENEMIES</div>

            <div class="value" id="enemyCount">
                0
            </div>

        </div>

    </div>

    <!-- HEALTH -->

    <div class="health">

        <div class="label">
            VITALITY
        </div>

        <div class="healthBar">

            <div id="health"></div>

        </div>

    </div>

    <!-- START -->

    <div id="startScreen">

        <div class="title">
            SHADOW SWORD
        </div>

        <div class="subtitle">
            2D ACTION ARENA
        </div>

        <p>
            WASD / ARROWS — MOVE &nbsp; | &nbsp;
            SPACE — JUMP &nbsp; | &nbsp;
            J — SWORD ATTACK
        </p>

        <button onclick="startGame()">
            START GAME
        </button>

    </div>

    <!-- GAME OVER -->

    <div id="gameOver">

        <h1>
            GAME OVER
        </h1>

        <h2>
            SCORE:
            <span id="finalScore">
                0
            </span>
        </h2>

        <button onclick="location.reload()">
            PLAY AGAIN
        </button>

    </div>

</div>


<script>

/* GAME VARIABLES */

const player =
document.getElementById("player");

const sword =
document.getElementById("sword");

const health =
document.getElementById("health");

const scoreText =
document.getElementById("score");

const enemyText =
document.getElementById("enemyCount");

let x =
window.innerWidth / 2;

let y =
window.innerHeight * .65;

let score = 0;

let hp = 100;

let gameStarted = false;

let enemies = [];

let keys = {};


/* KEYBOARD */

document.addEventListener(
"keydown",
function(e){

    keys[e.key.toLowerCase()] = true;

    if(e.code === "Space"){

        e.preventDefault();

        jump();

    }

    if(
        e.key.toLowerCase() === "j"
    ){

        attack();

    }

});


document.addEventListener(
"keyup",
function(e){

    keys[e.key.toLowerCase()] = false;

});


/* START */

function startGame(){

    gameStarted = true;

    document.getElementById(
        "startScreen"
    ).style.display = "none";

    spawnEnemy();

    spawnEnemy();

}


/* MOVEMENT */

function updatePlayer(){

    if(!gameStarted) return;

    let speed = 6;

    if(keys["a"] ||
       keys["arrowleft"]){

        x -= speed;

    }

    if(keys["d"] ||
       keys["arrowright"]){

        x += speed;

    }

    x = Math.max(
        40,
        Math.min(
            window.innerWidth - 100,
            x
        )
    );

    player.style.left =
        x + "px";

}


/* JUMP */

let jumping = false;

function jump(){

    if(jumping) return;

    jumping = true;

    player.style.transition =
        ".25s";

    player.style.bottom =
        "45%";

    setTimeout(()=>{

        player.style.bottom =
            "25%";

    },250);

    setTimeout(()=>{

        jumping = false;

    },500);

}


/* SWORD ATTACK */

let attacking = false;

function attack(){

    if(
        !gameStarted ||
        attacking
    ) return;

    attacking = true;

    sword.classList.add(
        "attack"
    );

    checkHits();

    setTimeout(()=>{

        sword.classList.remove(
            "attack"
        );

        attacking = false;

    },350);

}


/* CREATE ENEMY */

function spawnEnemy(){

    if(!gameStarted) return;

    const enemy =
    document.createElement("div");

    enemy.className =
        "enemy";

    enemy.innerHTML = `

        <div class="enemyHead"></div>

        <div class="enemyBody"></div>

    `;

    enemy.style.left =
        Math.random() *
        (window.innerWidth - 100)
        + "px";

    enemy.style.bottom =
        "25%";

    document.getElementById(
        "game"
    ).appendChild(enemy);

    enemies.push({
        element: enemy,
        x: parseFloat(
            enemy.style.left
        ),
        hp: 2
    });

    updateEnemyCount();

}


/* ENEMY MOVEMENT */

function updateEnemies(){

    enemies.forEach(
        enemy => {

            if(
                enemy.hp <= 0
            ) return;

            let dx =
                x - enemy.x;

            if(
                Math.abs(dx) > 70
            ){

                enemy.x +=
                    dx > 0 ? 1.5 : -1.5;

                enemy.element.style.left =
                    enemy.x + "px";

            }

            /* ENEMY ATTACK */

            if(
                Math.abs(
                    enemy.x - x
                ) < 65 &&
                Math.random() < .015
            ){

                damagePlayer();

            }

        }
    );

}


/* CHECK SWORD HIT */

function checkHits(){

    enemies.forEach(
        (enemy,index)=>{

            if(
                Math.abs(
                    enemy.x - x
                ) < 130
            ){

                enemy.hp--;

                enemy.element.classList.add(
                    "damage"
                );

                setTimeout(()=>{

                    enemy.element.classList.remove(
                        "damage"
                    );

                },200);

                if(
                    enemy.hp <= 0
                ){

                    enemy.element.remove();

                    enemies.splice(
                        index,
                        1
                    );

                    score += 100;

                    scoreText.textContent =
                        String(score)
                        .padStart(4,"0");

                    updateEnemyCount();

                    setTimeout(
                        spawnEnemy,
                        500
                    );

                }

            }

        }
    );

}


/* PLAYER DAMAGE */

function damagePlayer(){

    hp -= 10;

    health.style.width =
        hp + "%";

    player.classList.add(
        "damage"
    );

    setTimeout(()=>{

        player.classList.remove(
            "damage"
        );

    },200);

    if(hp <= 0){

        gameOver();

    }

}


/* GAME OVER */

function gameOver(){

    gameStarted = false;

    document.getElementById(
        "finalScore"
    ).textContent =
        score;

    document.getElementById(
        "gameOver"
    ).style.display =
        "flex";

}


/* ENEMY COUNT */

function updateEnemyCount(){

    enemyText.textContent =
        enemies.length;

}


/* GAME LOOP */

function gameLoop(){

    updatePlayer();

    updateEnemies();

    requestAnimationFrame(
        gameLoop
    );

}

gameLoop();

</script>

</body>
</html>