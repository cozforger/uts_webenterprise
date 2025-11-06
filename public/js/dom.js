window.onload = function () {
    const img1 = document.getElementById("img1");
    const img2 = document.getElementById("img2");
    const img3 = document.getElementById("img3");
    const basket = document.getElementById("basket");
    const basketStat = document.getElementById("basketstat");
    const text = document.getElementById("text1");
    const body = document.getElementById("bd");
    const chTextBtn = document.getElementById("chtext");
    const bcColBtn = document.getElementById("bccol");

    function updateBasketStatus() {
        const count = basket.querySelectorAll("img").length;
        basketStat.textContent = `The flower basket currently contains ${count} flower${
            count !== 1 ? "s" : ""
        }.`;
    }

    function addFlowerToBasket(imgSrc) {
        const newImg = document.createElement("img");
        newImg.src = imgSrc;
        newImg.style.width = "100px";
        newImg.style.margin = "5px";
        newImg.style.cursor = "pointer";

        newImg.onclick = function () {
            basket.removeChild(newImg);
            updateBasketStatus();
        };

        basket.appendChild(newImg);
        updateBasketStatus();
    }

    img1.onclick = function () {
        addFlowerToBasket(img1.src);
    };
    img2.onclick = function () {
        addFlowerToBasket(img2.src);
    };
    img3.onclick = function () {
        addFlowerToBasket(img3.src);
    };

    chTextBtn.onclick = function () {
        const color = prompt("Enter text color (e.g., red, blue, #ff0000):");
        if (color) text.style.color = color;
    };

    bcColBtn.onclick = function () {
        const color = prompt(
            "Enter background color (e.g., yellow, pink, #ffff00):"
        );
        if (color) body.style.backgroundColor = color;
    };
};
