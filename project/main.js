const sushiSoldSound = new Audio('../resources/sounds/cash-register.mp3');
const buySound = new Audio('../resources/sounds/buy-yay.mp3');
const bgMusic = new Audio('../resources/sounds/bg-music.mp3');

function showGamePopup(message, isSuccess = false) {
    const popupContainer = document.getElementById("sushiPopupContainer");
    const popup = document.createElement("div");
    popup.className = "sushiPopup" + (isSuccess ? " success" : " error");
    popup.innerHTML = `<span>${message}</span>`;
    popupContainer.appendChild(popup);
    setTimeout(() => {
        popup.remove();
    }, 3000);
}

document.getElementById("content").addEventListener("click", (e) => {
    console.log("Clicked on content");
    const clickedInsideOverlay = e.target.closest(
        ".toolConfCard, #toolConfOverlay, #catShopOverlay, #craftingOverlay, #UserOverlay, .buttonClass, #catDetailOverlay"
    );
    
    if (!clickedInsideOverlay) {
        closeAllOverlays();
    }
});


function loadToolsProductionOnce() {
    fetch("backend/data_tool_handler.php?fetchTools=true")
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            

            for (let i = 0; i < data.ownedTools.length; i++) {
                let tool = data.ownedTools[i];
                console.log(tool);
                setProduction(tool.ownedToolID, 0);
            }

             loadToolsData();
        })
       

        .catch((error) => {
            console.error("Error:", error);
        }
        );

}

function playMusic() {
    bgMusic.play();
    bgMusic.loop = true;
    bgMusic.volume = 0.03; 
    document.getElementById("playMusicBtn").style.display = "none";
 }

 function muteMusic() {
    if (bgMusic.volume === 0) {
        bgMusic.volume = 0.03; 
        document.getElementById("muteMusicBtn").innerText = "Mute Music";
    } else {
        bgMusic.volume = 0;
        document.getElementById("muteMusicBtn").innerText = "Unmute Music";
    }
 }


function loadToolsData() {
    fetch("backend/data_tool_handler.php?fetchTools=true")
        .then((response) => response.json())
        .then((data) => {
            console.log(data);

            let toolsbox = document.getElementById("ownedTools");
            toolsbox.innerHTML = "";

            for (let i = 0; i < data.ownedTools.length; i++) {
                let tool = data.ownedTools[i];
                console.log(tool);
                toolsbox.innerHTML += `
    <div class="tool" id="tool${tool.ownedToolID}">
        <h3 class="toolCatLabel">${tool.toolName}</h3>
        <img src=".././resources/images/tools/${tool.toolID}.png" onclick="toolConfOverlay(${tool.ownedToolID})" alt="${tool.toolName}">
        <img src=".././resources/images/sushi/${tool.sushiProduct}.png" alt="${tool.toolName}" class="sushiIcon">
        <p class="toolLevel">Level: ${tool.toolLevel}</p>
    </div>
`;

                checkIfCatEmployed(tool.ownedToolID);

                toolsbox.innerHTML += `
                </div>
            `;
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        }
        );
}

function setProduction(tool, state) {
    console.log("Setting production for tool ID: " + tool + " to state: " + state);
    if (state !== 0 && state !== 1) {
        console.error("Invalid state for production. Use 0 to stop and 1 to start.");
        return;
    }
    fetch("backend/data_tool_handler.php?setActiveProduction=" + tool + "&startProductionState=" + state)
    .then((response) => response.json())
    .then((data) => {
        console.log(data);
        if (data.code == 200) {
        } else {
            showGamePopup("Error starting production: " + data.message, false);
        }
    })
    .catch((error) => {
        console.error("Error:", error);
    });
}

function toolConfOverlay(ownedToolID) {
    document.getElementById("otherOverlays").innerHTML = "<div id='toolConfOverlay' class='overlay'></div>";
    let toolConfOverlay = document.getElementById("toolConfOverlay");
    fetch("backend/data_tool_handler.php?fetchUserTool=" + ownedToolID)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                let tool = data.tool;
                console.log(tool);
                

                toolConfOverlay.innerHTML = `
  <div class="toolConfCard">
    <h2>${tool.toolName}</h2>
    <div class="toolConfContent">
      <div class="toolImageSection">
        <img src="../resources/images/tools/${tool.toolID}.png" class="confToolImg" />
        <img src="../resources/images/sushi/${tool.sushiProduct}.png" class="confSushiImg" />
      </div>
      <div class="toolStats">
        <p><strong>Level:</strong> ${tool.toolLevel}</p>
        <p><strong>Upgrade Cost:</strong> ${tool.basePrice * (4* tool.toolLevel)} 💰</p>
        <button onclick="levelUpTool(${tool.ownedToolID})" class="confButton">Level Up</button>
        <button onclick="employCatOverlay(${tool.ownedToolID})" class="confButton">Employ / Change Cat</button>
      </div>
    </div>
  </div>
`;

                toolConfOverlay.style.display = "block";
            } else {
                return null;
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        }
        );
}

function employCatOverlay(ownedToolID) {
    fetch("backend/data_cat_handler.php?fetchOwnedUnemployedCats")
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            let catShop = document.getElementById("catShopOverlay");
            catShop.innerHTML = `<div id="catShopOverlayContent" class="overlayContentBox">`
            let catShopOverlayContent = document.getElementById("catShopOverlayContent");

            let cats = data.ownedCats;
            console.log(cats);

         
            
            for (let i = 0; i < cats.length; i++) {
          
                catShopOverlayContent.innerHTML += `
                <div class="catBox" class="overlayContent">
                    <h3>${data.ownedCats[i].catName}</h3>
                    <p>Level: ${data.ownedCats[i].catLevel}</p>
                    <button class="buyingButton" onclick="employCat(${ownedToolID}, ${data.ownedCats[i].ownedCatID}, ${data.ownedCats[i].catID})">Employ</button>
                </div>
            `;
            
        }
            catShop.innerHTML += `</div>`
        })
}

function showCatOverview(ownedCatID) {
    fetch("backend/data_cat_handler.php?fetchCatDetails=" + ownedCatID)
        .then((response) => response.json())
        .then((data) => {
            if (data.code === 200) {
                const cat = data.cat;
                let overlay = document.getElementById("otherOverlays");
                
                
                overlay.innerHTML = `
                    <div class="toolConfCard" id="catDetailOverlay">
                        <h2>${cat.catName}</h2>
                        <div class="toolConfContent">
                            <div class="toolImageSection">
                                <img src="../resources/images/cats/${cat.catID}.png" class="confToolImg" />
                            </div>
                            <div class="toolStats">
                                <p><strong>Level:</strong> <span id="catLevelValue">${cat.catLevel}</span></p>
                                <p><strong>Upgrade Cost:</strong> ${cat.levelUpPrice} 💰</p>
                                <button onclick="levelUpCat(${cat.ownedCatID})" class="confButton">Level Up</button>
                            </div>
                        </div>
                    </div>
                `;
                const catDetailOverlay = document.getElementById("catDetailOverlay");
                if (catDetailOverlay) {
                    catDetailOverlay.style.display = "block";
                    document.getElementById("content").addEventListener("click", (e) => {
                        console.log("Clicked on contenSDSDt");
                        catDetailOverlay.innerHTML = "";
                        catDetailOverlay.style.display = "none";
                 });
                }
            }
        });
}


function levelUpCat(ownedCatID) {
    console.log("Leveling up cat with ID: " + ownedCatID);
    fetch("backend/data_cat_handler.php?levelUpCat=" + ownedCatID)
        .then((response) => response.json())
        .then((data) => {
            if (data.code === 200) {
                showGamePopup("Cat leveled up!", true);
                if (document.getElementById("catLevelValue")) {
                    document.getElementById("catLevelValue").textContent = data.newLevel;
                }
                fetchUserData();
                loadToolsData();
            } else {
                showGamePopup(data.message || "Error leveling up cat.", false);
            }
        });
}

function employCat(ownedToolID, ownedCatID, catID) {
    fetch("backend/data_cat_handler.php?employCat=" + ownedToolID + "&ownedCat=" + ownedCatID + "&catID=" + catID)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                showGamePopup(data.message, true);
                fetchUserData();
                loadToolsData();
                if (data.codeCatAlreadyEmployed == 200) {
                    updateCatToolStatus(data.alreadyOwnedCatID);
                }
            } else {
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        }
        );
    updateCatToolStatus();
}

function updateCatToolStatus(ownedCatID) {
    fetch("backend/data_cat_handler.php?updateCatToolStatus=" + ownedCatID)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                console.log("Cat tool status updated successfully.");
            } else {
                console.log("Error updating cat tool status: " + data.error, false);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        });
    }

function levelUpTool(tool) {
    console.log(tool);
    fetch("backend/data_tool_handler.php?fetchUserTool=" + tool)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                let toolData = data.tool;
                console.log(toolData);
                fetch("backend/data_tool_handler.php?levelUpTool=" + tool + "&levelUpPrice=" + (toolData.basePrice * (4 * toolData.toolLevel)))
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                showGamePopup(data.message, true);
                fetchUserData();
                loadToolsData();
                toolConfOverlay(tool);
            } else {
                showGamePopup(data.message, false);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        }
        );
            } else {
                showGamePopup("Error fetching tool data: " + data.error, false);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        });
    
}

function generateUserOverlay() {
    clearAllOverlays();
    let userOverlay = document.getElementById("UserOverlay");
     fetch("backend/data_user_handler.php?fetchUserData")
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                userOverlay.innerHTML = `
                    <div class="userOverlayContent">
                        <h2>User Information</h2>
                        <p><strong>Username:</strong> ${data.username}</p>
                        <p><strong>Money:</strong> ${data.money}</p>
                        <p><strong>Level:</strong> ${data.level}</p>
                        <p><strong>Overall Sushi sold:</strong> ${data.sushiSold}</p>
                        <p><strong>overall Money made:</strong> ${data.moneyMade}</p>
                        <p><strong>Money to be earned for next level:</strong>${data.MoneyEarnedForNextLevel} </p>

                    </div>
                    `;
                userOverlay.style.display = "block";
            } else {
                return null;
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        }
    );
    
}

function checkIfCatEmployed(ownedToolID) {
    fetch("backend/data_cat_handler.php?checkIfCatEmployed=" + ownedToolID)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                console.log(ownedToolID)
                cat = data.cat;
                document.getElementById("tool" + ownedToolID).innerHTML += `<div class="catBox">
                   <img src=".././resources/images/cats/${cat.catID}.png" alt="${cat.catName}" onclick="showCatOverview(${cat.ownedCatID})">
                </div>`;
                console.log(data.activeProduction);
                if (data.activeProduction === 0) {
                    console.log("No active production for tool ID: " + ownedToolID);
                    startProduction(ownedToolID);
                }
            } else {
                return null;
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        }
        );
}


function fetchUserData() {
    fetch("backend/data_user_handler.php?fetchUserData=true")
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            document.getElementById("user").innerHTML = data.username;
            document.getElementById("money").innerHTML = "money: " + data.money;
            document.getElementById("level").innerHTML = "level: " + data.level;
        })
        .catch((error) => {
            console.error("Error:", error);
        }
        );
}

function startProduction(ownedToolID) {
    setProduction(ownedToolID, 1);    
  setInterval(() => {
    fetch("backend/data_tool_handler.php?startProduction=" + ownedToolID)
        .then((response) => response.json())
        .then((data) => {
            console.log(data.code);
            if (data.code === 200) {
                console.log("Production started for tool ID: " + ownedToolID);
                let sushiPrice = data.sellingPrice;
                let catMultiplier = data.catMultiplicator;
                let catLevel = data.catLevel;
                let toolLevel = data.toolLevel;
                let sushiID = data.sushiID;

                console.log("Sushi Price: " + sushiPrice);
                let sellPrice = sushiPrice * Math.max(1, (0.5 * catMultiplier)) * Math.max(1, (0.5 * catLevel)) * toolLevel;

                console.log(sellPrice);
                fetch("backend/data_user_handler.php?sellSushi=" + sellPrice)
                    .then((response) => response.json())
                    .then((data) => {
                        console.log(data);
                        if (data.code == 200) {
                            const sushiImage = `../resources/images/sushi/${sushiID}.png`;
                            showSushiPopup(sushiImage, sellPrice);
                            sushiSoldSound.play();
                            updateUserLevel();
                            fetchUserData();
                        } else {
                            showGamePopup("Error selling sushi: " + data.error, false);
                        }
                    })
                    .catch((error) => {
                        console.error("Error:", error);
                    });
            } else {
                showGamePopup("Error starting production: " + data.error, false);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        });
}, 8000);
}

function updateUserLevel() {
    fetch("backend/data_user_handler.php?updateUserLevel=true")
        .then((response) => response.json())
        .then((data) => {
            if (data.code == 200) {
                showGamePopup("You leveled up!");
                fetchUserData();
            } else {
                console.log("Error updating user level: " + data.message, false);
            }
        }
        )
        .catch((error) => {
            console.error("Error:", error);
        }
        );

}
function clearAllOverlays() {
    document.getElementById("craftingOverlay").innerHTML = "";
    document.getElementById("catShopOverlay").innerHTML = "";
    document.getElementById("UserOverlay").innerHTML = "";
}
function generateCraftingOverlay() {
    clearAllOverlays();
    let craftingOverlay = document.getElementById("craftingOverlay");
    craftingOverlay.innerHTML = `<div id="craftingOverlayContent" class="overlayContentBox"></div>`;
    let craftingOverlayContent = document.getElementById("craftingOverlayContent");

    fetch("backend/data_tool_handler.php?fetchAllTools=true")
        .then((response) => response.json())
        .then((data) => {
            let tools = data.allTools;
            for (let i = 0; i < tools.length; i++) {
                let tool = tools[i];
                craftingOverlayContent.innerHTML += `
                    <div class="shopItem">
                        <img src="../resources/images/tools/${tool.toolID}.png" alt="${tool.toolName}">
                        <div class="shopInfo">
                            <div class="shopName">${tool.toolName}</div>
                            <div class="shopPrice">${tool.basePrice} 💰</div>
                        </div>
                        <button class="buyingButton" onclick="buyTool(${tool.toolID})">Buy</button>
                    </div>
                `;
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        });
}



function generateCatShopOverlay() {
    clearAllOverlays();
    let catShop = document.getElementById("catShopOverlay");
    catShop.innerHTML = `<div id="catShopOverlayContent" class="overlayContentBox"></div>`;
    let catShopOverlayContent = document.getElementById("catShopOverlayContent");

    fetch("backend/data_cat_handler.php?fetchAllCats=true")
        .then((response) => response.json())
        .then((data) => {
            let cats = data.allCats;
            for (let i = 0; i < cats.length; i++) {
                let cat = cats[i];

                catShopOverlayContent.innerHTML += `
                    <div class="shopItem">
                        <img src="../resources/images/cats/${cat.catID}.png" alt="${cat.catName}">
                        <div class="shopInfo">
                            <div class="shopName">${cat.catName}</div>
                            <div class="shopPrice">${cat.basePrice} 💰</div>
                        </div>
                        <button class="buyingButton" onclick="buyCat(${cat.catID})">Buy</button>
                    </div>
                `;
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        });
}

function buyTool(toolID) {
    fetch("backend/data_tool_handler.php?buyTool=" + toolID)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                showGamePopup(data.message, true);
                fetchUserData();
                loadToolsData();
                buySound.play();
            } else {
                showGamePopup("Error buying tool: " + data.error, false);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        });
}
function buyCat(catID) {
    console.log(catID);
    fetch("backend/data_cat_handler.php?buyCat=" + catID)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
            if (data.code == 200) {
                showGamePopup(data.message, true);
                fetchUserData();
                buySound.play();
            } else {
                showGamePopup("Error buying tool: " + data.error, false);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
        });
    loadToolsData();
}
function showSushiPopup(imageSrc, moneyEarned) {
    console.log(imageSrc)
    const popupContainer = document.getElementById("sushiPopupContainer");

    const popup = document.createElement("div");
    popup.className = "sushiPopup";
    popup.innerHTML = `
        <img src="${imageSrc}" alt="Sushi">
        <span>+ $${moneyEarned}</span>
    `;

    popupContainer.appendChild(popup);

    setTimeout(() => {
        popup.remove();
    }, 3000);
}
function closeAllOverlays() {
  const overlays = [
    document.getElementById("toolConfOverlay"),
    document.getElementById("catShopOverlay"),
    document.getElementById("craftingOverlay"),
    document.getElementById("UserOverlay"),
  ];

  overlays.forEach(overlay => {
    if (overlay) overlay.innerHTML = "";
  });

  currentlyOpenToolID = null; 
}

fetchUserData();
loadToolsProductionOnce();
