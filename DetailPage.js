likeBtn = document.querySelector(".like-btn");
likeCount = document.querySelector(".like-count");

likeBtn.addEventListener("click", function () {
    currentLikes = parseInt(likeCount.textContent) || 0;

    if (likeBtn.classList.contains("liked")) {
        likeBtn.classList.remove("liked");
        likeCount.textContent = currentLikes - 1 + " Likes";
    } else {
        likeBtn.classList.add("liked");
        likeCount.textContent = currentLikes + 1 + " Likes";
    }
});


commentInput = document.querySelector(".comment-input");
postCommentBtn = document.querySelector(".post-comment-btn");
commentsList = document.querySelector(".comments-list");

postCommentBtn.addEventListener("click", function () {

    if (!validateComment()) {
        return;
    }


    newCommentText = commentInput.value.trim();

    newComment = document.createElement("div");
    newComment.classList.add("comment");

    newComment.innerHTML = `
        <div class="comment-header">
            <p class="comment-author"><strong>You</strong> <span class="comment-date">Just now</span></p>
        </div>
        <p class="comment-text">${newCommentText}</p>
    `;

    commentsList.appendChild(newComment);

    commentInput.value = "";
    alert("Comment posted!");
});


function validateComment() {
    commentText = commentInput.value.trim();

    if (commentText === "") {
        alert("Comment cannot be empty");
        return false;
    }

    if (commentText.length < 3) {
        alert("Comment must be at least 3 characters");
        return false;
    }

    return true;
}


deleteBtn = document.querySelector(".comment-form .edit-btn");

deleteBtn.addEventListener("click", function () {
    confirmDelete = confirm("Are you sure you want to delete this comment?");
    if (confirmDelete) {
        firstComment = document.querySelector(".comment");
        if (firstComment) {
            firstComment.remove();
            alert("Comment deleted");
        }
    }
});


editPostBtn = document.querySelector(".post-actions .edit-btn");

editPostBtn.addEventListener("click", function () {
    window.location.href = "EditPage.html";
});


watchBtn = document.querySelector(".watch-video-btn");

watchBtn.addEventListener("click", function () {
    alert("Opening video... (feature not connected to URL yet)");
});
