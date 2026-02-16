<aside class="sidebar p-3 logo">
    <img src="./images/SDALogoDesign.png" alt="sda">
</aside> 
<script>
function interpolateColor(color1, color2, factor) {
    const result = color1.slice();
    for (let i = 0; i < 3; i++) {
        result[i] = Math.round(result[i] + factor * (color2[i] - color1[i]));
    }
    return result;
}

function rgbToCss(rgb) {
    return `rgb(${rgb[0]}, ${rgb[1]}, ${rgb[2]})`;
}

window.addEventListener('scroll', function () {
    const sidebar = document.querySelector('.logo');

    const scrollTop = window.scrollY;
    const maxScroll = document.body.scrollHeight - window.innerHeight;
    const scrollFraction = Math.min(scrollTop / maxScroll, 1);

    const startColor = [46, 79, 117];   // Dark blue (from Capture.JPG)
    const endColor = [246, 246, 246];   // Light gray (from Capture1.JPG)

    const mixedColor = interpolateColor(startColor, endColor, scrollFraction);
    sidebar.style.backgroundColor = rgbToCss(mixedColor);
});
</script>
