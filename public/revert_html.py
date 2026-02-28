import os
import re

file_path = r'c:\laragon\www\majesticbalitrip\resources\views\pages\public\⚡home.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Remove Stats Bar
content = re.sub(r'<!-- ===================== STATS BAR \(NEW\) ===================== -->.*?</section>', '', content, flags=re.DOTALL)

# Remove Parallax CTA
content = re.sub(r'<!-- ===================== PARALLAX CTA \(NEW\) ===================== -->.*?</section>', '', content, flags=re.DOTALL)

# Remove Gallery Strip
content = re.sub(r'<!-- ===================== GALLERY STRIP \(NEW\) ===================== -->.*?</section>', '', content, flags=re.DOTALL)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Successfully removed the NEW sections.")
