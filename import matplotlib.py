import matplotlib.pyplot as plt

# Data waktu
t = [10, 20, 30, 40, 50, 60, 70]

# Data hasil perhitungan -ln(h/h0)
vertikal = [0.0904, 0.1888, 0.2987, 0.4230, 0.5635, 0.6931, 0.8839]
horizontal = [0.0904, 0.1888, 0.2987, 0.3969, 0.4501, 0.5945, 0.6931]

# Plot grafik
plt.figure(figsize=(7,5))
plt.plot(t, vertikal, marker='o', color='blue', label='Vertikal')
plt.plot(t, horizontal, marker='s', color='red', label='Horizontal')

# Label dan judul
plt.xlabel("Waktu (s)")
plt.ylabel("−ln(h/h₀)")
plt.title("Grafik −ln(h/h₀) terhadap Waktu")
plt.legend()
plt.grid(True)
plt.show()
