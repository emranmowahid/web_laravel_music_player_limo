<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Media Player</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            background: black;
            overflow: hidden;
        }


        #screen {

            width: 100vw;
            height: 100vh;

            background: black;

            position: fixed;

            top: 0;
            left: 0;

        }


        .media {

            width: 100vw;
            height: 100vh;

            object-fit: contain;

            position: absolute;

            top: 0;
            left: 0;

        }


        #video {
            display: none;
        }


        /* Black screen */

        #blackScreen {

            display: none;

            position: fixed;

            z-index: 9999;

            top: 0;
            left: 0;

            width: 100vw;
            height: 100vh;

            background: black;

        }

    </style>

</head>


<body>


<div id="screen">


    <!-- IMAGE -->

    <img
        id="image"
        class="media"
        alt="Image"
    >


    <!-- VIDEO -->

    <video
        id="video"
        class="media"
        controls
    >
    </video>


    <!-- MUSIC -->

    <audio id="audio"></audio>


</div>


<!-- BLACK SCREEN -->

<div id="blackScreen"></div>



<script>



const images = @json($images);
const videos = @json($videos);
const music = @json($music);

const img = document.getElementById('image');
const vid = document.getElementById('video');
const audio = document.getElementById('audio');
const black = document.getElementById('blackScreen');

let i = 0, v = 0, m = 0;
let mode = 'image';
let screenOn = false;
//let paused = false;
let timer;

// function showImage() {
//     if (!images.length) return;

//     mode = 'image';
//     vid.pause();
//     vid.style.display = 'none';
//     img.style.display = 'block';
//     img.src = images[i];

//     if (!paused) audio.play().catch(() => {});
// }

function showImage() {
    if (!images.length) return;

    mode = 'image';

    vid.pause();
    vid.style.display = 'none';

    img.style.display = 'block';
    img.src = images[i];

    if (screenOn) {
        audio.play().catch(() => {});
    }
}

// function showVideo() {
//     if (!videos.length) return;

//     mode = 'video';
//     audio.pause();
//     img.style.display = 'none';
//     vid.style.display = 'block';
//     vid.src = videos[v];

//     if (!paused) vid.play().catch(() => {});
// }

function showVideo() {
    if (!videos.length) return;

    mode = 'video';

    audio.pause();

    img.style.display = 'none';

    vid.style.display = 'block';
    vid.src = videos[v];

    if (screenOn) {
        vid.play().catch(() => {});
    }
}

function nextImage() {
    if (!images.length) return;
    i = (i + 1) % images.length;
    showImage();
}

function prevImage() {
    if (!images.length) return;
    i = (i - 1 + images.length) % images.length;
    showImage();
}

function nextVideo() {
    if (!videos.length) return;
    v = (v + 1) % videos.length;
    showVideo();
}

function prevVideo() {
    if (!videos.length) return;
    v = (v - 1 + videos.length) % videos.length;
    showVideo();
}

// function nextMusic() {
//     if (!music.length) return;
//     m = (m + 1) % music.length;
//     audio.src = music[m];

//     if (mode === 'image' && !paused)
//         audio.play().catch(() => {});
// }

function nextMusic() {
    if (!music.length) return;

    m = (m + 1) % music.length;
    audio.src = music[m];

    if (mode === 'image' && screenOn) {
        audio.play().catch(() => {});
    }
}

// function togglePause() {
//     paused = !paused;

//     if (mode === 'image') {
//         paused ? audio.pause() : audio.play().catch(() => {});
//     } else {
//         paused ? vid.pause() : vid.play().catch(() => {});
//     }
// }

// function screenOff() {
//     screenOn = false;
//     black.style.display = 'block';
//     audio.pause();
//     vid.pause();
// }

// function screenOnAgain() {
//     screenOn = true;
//     black.style.display = 'none';

//     if (!paused) {
//         if (mode === 'image') audio.play().catch(() => {});
//         else vid.play().catch(() => {});
//     }

//     resetTimer();
// }

// function toggleScreen() {
//     if (screenOn) screenOff();
//     else screenOnAgain();
// }

function screenOff() {
    screenOn = false;

    black.style.display = 'block';

    audio.pause();
    vid.pause();
}

function screenOnAgain() {
    screenOn = true;

    black.style.display = 'none';

    if (mode === 'image') {
        audio.play().catch(() => {});
    } else {
        vid.play().catch(() => {});
    }

    resetTimer();
}

function toggleScreen() {
    if (screenOn) {
        screenOff();
    } else {
        screenOnAgain();
    }
}

function resetTimer() {
    clearTimeout(timer);
    if (screenOn) timer = setTimeout(screenOff, 120000);
}

function prevMusic() {
    if (!music.length) return;

    m = (m - 1 + music.length) % music.length;
    audio.src = music[m];

    if (mode === 'image' && screenOn) {
        audio.play().catch(() => {});
    }
}

// KEYBOARD
document.addEventListener('keydown', function(e) {
    const key = e.key.toLowerCase();

    if (['arrowright', 'arrowleft', 'arrowup', 'arrowdown'].includes(key)) {
        e.preventDefault();
    }

    if (key === 'l') {
        toggleScreen();
        return;
    }

    if (!screenOn) return;

    resetTimer();

    switch (key) {
         case 'shift':
        if (mode === 'image') {
            showVideo();
        } else {
            showImage();
        }
        break;

    case 'arrowright':
        if (mode === 'image') {
            nextImage();
        } else {
            nextVideo();
        }
        break;

    case 'arrowleft':
        if (mode === 'image') {
            prevImage();
        } else {
            prevVideo();
        }
        break;

    case 'arrowup':
        if (mode === 'image') {
            nextMusic();
        }
        break;

    case 'arrowdown':
        if (mode === 'image') {
            prevMusic();
        }
        break;
    case ',':
            audio.volume = Math.max(0, audio.volume - 0.1);
            vid.volume = Math.max(0, vid.volume - 0.1);
            break;
    case '.':
            audio.volume = Math.min(1, audio.volume + 0.1);
            vid.volume = Math.min(1, vid.volume + 0.1);
            break;
    }
});

// MOUSE MOVEMENT
document.addEventListener('mousemove', resetTimer);

document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
        screenOff();
    }
});

audio.addEventListener('ended', function () {
    nextMusic();
});

// INITIAL MEDIA
if (music.length) audio.src = music[0];

if (images.length) showImage();
else if (videos.length) showVideo();


black.style.display = 'block';

audio.pause();
vid.pause();


resetTimer();


</script>


</body>
</html>