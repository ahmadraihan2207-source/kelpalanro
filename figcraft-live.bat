@echo off
echo ========================================================
echo  Membuka FigCraft dalam Mode Live Design (--control 7979)
echo ========================================================

:: Tutup instance FigCraft lama yang belum memakai mode live
taskkill /F /IM figcraft.exe 2>nul

:: Jalankan FigCraft dengan port kontrol live dan buka Untitled.figcraft
start "" "C:\Program Files\ArtCraft\FigCraft\figcraft.exe" --control 7979 "%~dp0Untitled.figcraft"

echo.
echo FigCraft berhasil dijalankan dalam mode Live Design pada port 7979!
echo.

