const body = document.querySelector('#body');
const darkTheme = document.querySelector('#dark');
const lightTheme = document.querySelector('#light');

darkTheme.onclick = function(){
    body.style.cssText += 'background-color:black;color:rgb(187, 217, 244'
}
lightTheme.onclick = function(){
    body.style.backgroundColor = 'rgb(187, 217, 244'
}

