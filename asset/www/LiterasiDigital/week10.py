# Program Traversal Daftar Teman

# Input jumlah teman
jumlah = int(input("Masukkan jumlah teman: "))

# Input nama teman satu per satu
teman = []
for i in range(jumlah):
    nama = input(f"Masukkan nama teman ke-{i+1}: ")
    teman.append(nama)

print("\nMenampilkan daftar teman:")
# Traversal list teman
for i in range(len(teman)):
    print(f"Teman ke-{i+1}: {teman[i]}")
