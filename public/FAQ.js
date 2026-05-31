const questions= document.querySelectorAll('.quests-answ');
questions.forEach(function(question){
    const btn = question.querySelector ('.quest-btn');
    btn.addEventListener("click",function(){
        questions.forEach(function(item){
            if(item !==question){
                item.classList.remove("show-text");
            }
        })
        question.classList.toggle("show-text");
    })
})