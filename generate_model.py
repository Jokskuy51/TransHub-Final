import pandas as pd
import numpy as np
import joblib
import os

from sklearn.ensemble import RandomForestRegressor
from sklearn.preprocessing import StandardScaler, OneHotEncoder

# =========================
# 1. Setup folder
# =========================
os.makedirs("model", exist_ok=True)

# =========================
# 2. Dummy dataset
# =========================
np.random.seed(42)

df = pd.DataFrame({
    "month": np.random.randint(1, 13, 300),
    "weekday": np.random.randint(0, 7, 300),
    "year": np.random.randint(2020, 2026, 300),
    "jenis_moda": np.random.choice(
        ["MRT", "TransJakarta", "KRL"],
        300
    ),
    "jumlah_penumpang": np.random.randint(50000, 500000, 300)
})

# =========================
# 3. Preprocessing
# =========================
X = df.drop("jumlah_penumpang", axis=1)
y = df["jumlah_penumpang"]

encoder = OneHotEncoder(sparse_output=False)

encoded = encoder.fit_transform(X[["jenis_moda"]])

encoded_df = pd.DataFrame(
    encoded,
    columns=encoder.get_feature_names_out(["jenis_moda"])
)

X = pd.concat([X.drop("jenis_moda", axis=1), encoded_df], axis=1)

scaler = StandardScaler()
X_scaled = scaler.fit_transform(X)

# =========================
# 4. Train model
# =========================
model = RandomForestRegressor(
    n_estimators=100,
    random_state=42
)
model.fit(X_scaled, y)

# =========================
# 5. SAVE FILE .PKL
# =========================
joblib.dump(model, "model/RandomForest_Tuned.pkl")
joblib.dump(scaler, "model/scaler.pkl")
joblib.dump(encoder, "model/onehot_encoder.pkl")

print("✅ MODEL BERHASIL DIGENERATE")
