const main = document.body.querySelector("main");

function CreateNumber(number, digit_element_class) {
  function CreateDigits() {
    const width = 7.5;
    const to_return = document.createDocumentFragment();
    for(const digit of String(number)) {
      const digit_element = document.createElement("div");
      digit_element.classList.add("digit", digit_element_class);
      digit_element.style.backgroundPositionX = `-${width / 2 + width * 2 * Number(digit)}px`;
      to_return.appendChild(digit_element);
    }
    return to_return;
  }

  const to_return = document.createElement("div");
  to_return.classList.add("number");
  to_return.appendChild(CreateDigits());
  return to_return;
}

const princess = main.querySelector("#princess");
const princess_style = getComputedStyle(princess);
const princess_left = parseInt(princess_style.left);
const princess_width = parseInt(princess_style.width);
princess.appendChild(CreateNumber(25, "red"));

const galahads = main.getElementsByClassName("galahad");
const galahad_width = 15;

function CreateGalahad() {
  const previous_index = galahads.length - 1;
  const to_return = document.createElement("div");
  let power;
  let power_css_class;
  if(previous_index >= 0 && galahads[previous_index].classList.contains("strong")) {
    power = Math.floor(1 + Math.random() * 23);
    power_css_class = "weak";
  }
  else {
    power = Math.floor(1 + Math.random() * 49);
    power_css_class = power >= 25 ? "strong" : "weak";
  }
  to_return.classList.add("galahad", power_css_class, "idle");
  to_return.style.left = `${princess_left - (galahad_width / 2 + galahad_width * galahads.length)}px`;
  to_return.appendChild(CreateNumber(power, "blue"));
  return to_return;
}

let galahad;
do {
  galahad = CreateGalahad();
  main.appendChild(galahad);
} while(galahad.offsetLeft >= 0);

const skeleton_idle = main.querySelector(".skeleton.idle");
const skeleton = main.querySelector(".skeleton.fall");

function Move() {
  function MoveGalahad(i, galahad) {
    galahad.classList.replace("idle", "walk");
    const animation = galahad.animate([
      {
        left: `${princess_left - (-galahad_width / 2 + galahad_width * i)}px`
      }
    ], {
      duration: 600,
      fill: "forwards"
    });
    animation.addEventListener("finish", function(e) {
      galahad.classList.replace("walk", "idle");
    });
    if(i == 0)
      animation.addEventListener("finish", function(e) {
        Fight(galahad);
      });
  }
  
  main.appendChild(CreateGalahad());
  for(let i = 0, galahad = galahads[i]; i < galahads.length; galahad = galahads[++i])
    setTimeout(MoveGalahad, 200 * i, i, galahad);
}

function Fight(galahad) {
  function WinOrLose(stage1, stage2) {
    setTimeout(function() {
      stage1();
      setTimeout(stage2, 1200);
    }, 266.66);
  }

  let finished;
  princess.classList.replace("idle", "attack");
  princess.getAnimations()[0].addEventListener("finish", function(e) {
    princess.classList.replace("attack", "idle");
    if(finished)
      Move();
    else
      finished = true;
  });

  let stage1, stage2;
  if(galahad.classList.contains("weak")) {
    stage1 = function() {
      galahad.parentElement.removeChild(galahad);
    };
    stage2 = function() {
      skeleton.getAnimations()[0].play();
      if(finished)
        Move();
      else
        finished = true;
    };
  } else {
    stage1 = function() {
      galahad.removeChild(galahad.querySelector(".number"));
      galahad.getAnimations()[1].cancel();
      galahad.classList.add("fall");
    };
    stage2 = function() {
      const animation = galahad.getAnimations()[1];
      animation.play();
      animation.addEventListener("finish", function(e) {
        galahad.classList.remove("fall", "idle");
        galahad.classList.add("run");
        const distance = (main.offsetWidth + galahad.offsetWidth / 2) - skeleton_idle.offsetLeft;
        const top = `${skeleton_idle.offsetTop - 4}px`;
        galahad.animate([
          {
            offset: 4 / distance,
            top: top
          },
          {
            offset: 1,
            transform: `translate(0, -100%)`,
            left: "100%",
            top: top
          }
        ], {
          duration: distance * 8.335
        }).addEventListener("finish", function(e) {
          galahad.parentElement.removeChild(galahad);
          if(finished)
            Move();
          else
            finished = true;
        });
      });
    };
  }
  WinOrLose(stage1, stage2);
}

Move();