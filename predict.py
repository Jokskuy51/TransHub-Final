import sys
import json
import joblib
import pandas as pd
import numpy as np

# =========================
# LOAD MODEL
# =========================
model = joblib.load("model/RandomForest_Tuned.pkl")
scaler = joblib.load("model/scaler.pkl")
encoder = joblib.load("model/onehot_encoder.pkl")

# =========================
# AMBIL ARGUMENT
# =========================
tanggal = sys.argv[1]          # format: YYYY-MM-DD
jenis_moda = sys.argv[2]       # MRT / TransJakarta / KRL

date = pd.to_datetime(tanggal)

input_df = pd.DataFrame({
    "month": [date.month],
    "weekday": [date.weekday()],
    "year": [date.year],
    "jenis_moda": [jenis_moda]
})

# =========================
# PREPROCESS
# =========================
encoded = encoder.transform(input_df[["jenis_moda"]])
encoded_df = pd.DataFrame(
    encoded,
    columns=encoder.get_feature_names_out(["jenis_moda"])
)

input_df = pd.concat(
    [input_df.drop("jenis_moda", axis=1), encoded_df],
    axis=1
)

input_scaled = scaler.transform(input_df)

# =========================
# PREDICT
# =========================
prediksi = model.predict(input_scaled)[0]

# =========================
# OUTPUT JSON
# =========================
print(json.dumps({
    "tanggal": tanggal,
    "moda": jenis_moda,
    "prediksi_penumpang": int(prediksi)
}))
