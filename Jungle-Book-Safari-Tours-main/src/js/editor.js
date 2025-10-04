/*const boldButton = document.getElementById('bold');
const italicButton = document.getElementById('italic');
const underlineButton = document.getElementById('underline');
const leftAlignButton = document.getElementById('left');
const centerAlignButton = document.getElementById('center');
const rightAlignButton = document.getElementById('right');
const orderedListButton = document.getElementById('orderedlist');
const unorderedListButton = document.getElementById('unorderedlist');
const textOutput = document.getElementById('textOutput');

// ... (rest of your code)
// Ensure textOutput exists before adding event listeners
if (textOutput && textOutput.classList) {

  boldButton.addEventListener('click', () => {
    textOutput.style.fontWeight = 'bold';
  });

  italicButton.addEventListener('click', () => {
    textOutput.style.fontStyle = 'italic';
  });

  underlineButton.addEventListener('click', () => {
    textOutput.style.textDecoration = 'underline';
  });

  leftAlignButton.addEventListener('click', () => {
    textOutput.style.textAlign = 'left';
  });

  centerAlignButton.addEventListener('click', () => {
    textOutput.style.textAlign = 'center';
  });

  rightAlignButton.addEventListener('click', () => {
    textOutput.style.textAlign = 'right';
  });

  orderedListButton.addEventListener('click', () => {
    const orderedList = document.createElement('ol');
    textOutput.innerHTML = '';
    textOutput.appendChild(orderedList);
  });

  unorderedListButton.addEventListener('click', () => {
    const unorderedList = document.createElement('ul');
    textOutput.innerHTML = '';
    textOutput.appendChild(unorderedList);
  });
} else {
  console.error('Element with ID "textOutput" not found or classList is not supported!');
}*/

const textArea = document.getElementById("textarea");

function f1(text){
  let value = text.value;
  textArea.style.fontSize= value + "px";
}

function f2(text){
  if(textArea.style.fontWeight == "bold"){
    textArea.style.fontWeight = "normal";
  } else{
    textArea.style.fontWeight = "bold";
  }
}

function f3(text){
  if(textArea.style.fontStyle == "italic"){
    textArea.style.fontStyle = "normal";
  } else{
    textArea.style.fontStyle = "italic";
  }
}

function f4(text){
  if(textArea.style.textDecoration == "underline"){
    textArea.style.textDecoration = "none";
  } else{
    textArea.style.textDecoration = "underline";
  }
}

function f5(text){
  textArea.style.textAlign ="left";
}

function f6(text){
  textArea.style.textAlign ="center";
}

function f7(text){
  textArea.style.textAlign ="right";
}