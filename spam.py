import pyautogui, time

time.sleep(5)
text = open("text.txt", "r")

for i in text:
    pyautogui.typewrite(i)
    pyautogui.press("enter")
