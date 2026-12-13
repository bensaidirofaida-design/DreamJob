
function playVideo() {
  var video = document.getElementById('jobVideo');
  var thumbnail = document.getElementById('thumbnail');
  video.style.display = 'block'; // Show the video
  thumbnail.style.display = 'none'; // Hide the thumbnail
  video.play(); // Play the video
  document.querySelector('.play-icon').style.display = 'none'; // Hide play icon
  document.getElementById('pauseButton').style.display = 'block'; // Show pause button
  document.getElementById('closeButton').style.display = 'block'; // Show close button
}

function pauseVideo() {
  var video = document.getElementById('jobVideo');
  if (!video.paused) {
    video.pause(); // Pause the video
  }
}

function closeVideo() {
  var video = document.getElementById('jobVideo');
  var thumbnail = document.getElementById('thumbnail');
  video.pause(); // Stop the video
  video.currentTime = 0; // Reset video to the start
  video.style.display = 'none'; // Hide the video
  thumbnail.style.display = 'block'; // Show the thumbnail image again
  document.querySelector('.play-icon').style.display = 'block'; // Show play button
  document.getElementById('pauseButton').style.display = 'none'; // Hide pause button
  document.getElementById('closeButton').style.display = 'none'; // Hide close button
}
