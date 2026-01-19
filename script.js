
const featuresBtn = document.getElementById("featuresBtn");
  const featuresMenu = document.getElementById("featuresMenu");

  // Only set up features dropdown if elements exist
  if (featuresBtn && featuresMenu) {
    // Toggle dropdown on button click
    featuresBtn.addEventListener("click", function (event) {
      event.stopPropagation(); // Prevent closing when button is clicked
      featuresMenu.classList.toggle("show");
    });

    // Close dropdown when clicked outside
    document.addEventListener("click", function (e) {
      if (!featuresMenu.contains(e.target) && !featuresBtn.contains(e.target)) {
        featuresMenu.classList.remove("show");
      }
    });
  }

  // Mobile nav toggle (if you're using it)
  function toggleMenu() {
    document.getElementById("mainNav").classList.toggle("open");
  }


//   pages 
function allowDrop(ev) {
  ev.preventDefault();
}

function drag(ev) {
  ev.dataTransfer.setData("text", ev.target.innerHTML);
}

function drop(ev) {
  ev.preventDefault();
  const data = ev.dataTransfer.getData("text");
  const newBlock = document.createElement("div");
  newBlock.className = "block";
  newBlock.innerHTML = data;
  ev.target.appendChild(newBlock);
}

async function generateContent() {
  const prompt = document.getElementById("prompt").value;
  const output = document.getElementById("aiOutput");
  output.innerText = "⏳ Generating...";
  const res = await fetch('api/generate_content.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ prompt })
  });
  const data = await res.json();
  output.innerText = data.choices[0].message.content;
}

async function generateImage() {
  const prompt = document.getElementById("imagePrompt").value;
  const output = document.getElementById("imageOutput");
  output.innerHTML = "⏳ Generating...";
  const res = await fetch('api/generate_image.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ prompt })
  });
  const data = await res.json();
  const url = data.data[0].url;
  output.innerHTML = `<img src="${url}" width="100%" />`;
}


async function saveProject() {
  const title = document.getElementById('projectTitle').value;
  const content = document.getElementById('dropZone').innerHTML;

  const res = await fetch('api/save_project.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ title, content })
  });

  const data = await res.json();
  if (data.status === 'success') {
    alert('✅ Project Saved! ID: ' + data.project_id);
  } else {
    alert('❌ Failed to save: ' + data.message);
  }
}
async function generateImage() {
  const prompt = document.getElementById("imagePrompt").value;
  const res = await fetch('api/generate_image.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ prompt })
  });
  const data = await res.json();
  const url = data.data[0].url;
  document.getElementById("generatedImage").innerHTML = `<img src="${url}" width="300" />`;
}



window.onload = () => {
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('auth_required')) {
    openModal('login');
  }
};




