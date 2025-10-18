# ============================================================
# 1️⃣ Importação, Legenda e Visualização dos dados
# ============================================================

import pandas as pd
import os
from tabulate import tabulate

# Caminho do CSV (obtido via kagglehub)
csv_path = os.path.join(mragpavank_heart_diseaseuci_path, "heart.csv")

if not os.path.exists(csv_path):
    raise FileNotFoundError(f"❌ Arquivo 'heart.csv' não encontrado em: {csv_path}")
else:
    print(f"✅ Arquivo localizado: {csv_path}")

df = pd.read_csv(csv_path)

# ------------------------------------------------------------
# Legenda das variáveis
# ------------------------------------------------------------
colunas_legenda = {
    "age": "Idade do paciente (em anos)",
    "sex": "Sexo (1 = masculino, 0 = feminino)",
    "cp": "Tipo de dor no peito (0 = típica angina, 1 = angina atípica, 2 = dor não anginosa, 3 = assintomático)",
    "trestbps": "Pressão arterial em repouso (mm Hg)",
    "chol": "Colesterol sérico (mg/dl)",
    "fbs": "Glicemia de jejum > 120 mg/dl (1 = verdadeiro, 0 = falso)",
    "restecg": "Resultados do eletrocardiograma em repouso",
    "thalach": "Frequência cardíaca máxima alcançada",
    "exang": "Angina induzida por exercício (1 = sim, 0 = não)",
    "oldpeak": "Depressão do segmento ST após exercício",
    "slope": "Inclinação do pico do segmento ST",
    "ca": "Número de vasos principais coloridos por fluoroscopia (0–4)",
    "thal": "Status talassêmico (1 = normal, 2 = defeito fixo, 3 = defeito reversível)",
    "target": "Presença de doença cardíaca (1 = presente, 0 = ausente)"
}

print("\n===== 🩺 LEGENDA DAS VARIÁVEIS DO DATASET =====")
print(tabulate(list(colunas_legenda.items()), headers=["Coluna", "Descrição"], tablefmt="fancy_grid"))

print("\n===== Primeiras 10 Linhas =====")
print(tabulate(df.head(10), headers='keys', tablefmt='fancy_grid', showindex=False))

print(f"\nDimensões: {df.shape[0]} linhas e {df.shape[1]} colunas")
print("\nTipos de Dados:")
print(tabulate(df.dtypes.reset_index().values, headers=["Coluna", "Tipo"], tablefmt="fancy_grid"))





















# ============================================================
# 2️⃣ Heurística de Risco Cardíaco
# ============================================================

print("\n===== ⚕️ Heurística de Risco Cardíaco =====")

def calcular_risco(linha):
    score = 0
    if linha["age"] > 50: score += 1
    if linha["sex"] == 1: score += 1
    if linha["trestbps"] > 130: score += 1
    if linha["chol"] > 240: score += 1
    if linha["fbs"] == 1: score += 1
    if linha["exang"] == 1: score += 1
    if linha["oldpeak"] > 2: score += 1
    return score

df["risk_score"] = df.apply(calcular_risco, axis=1)

def classificar_risco(score):
    if score <= 2:
        return "Baixo"
    elif score <= 4:
        return "Médio"
    else:
        return "Alto"

df["risk_level"] = df["risk_score"].apply(classificar_risco)

print(tabulate(
    df[["age","sex","trestbps","chol","fbs","exang","oldpeak","risk_score","risk_level"]].head(10),
    headers="keys", tablefmt="fancy_grid", showindex=False
))

acuracia_heuristica = (df["risk_level"].map({"Baixo":0,"Médio":1,"Alto":1}) == df["target"]).mean()
print(f"\n💡 Acurácia da Heurística: {acuracia_heuristica*100:.2f}%")
print("Esta é uma regra empírica baseada em fatores clínicos simples.\n")















# ============================================================
# 3️⃣ Divisão Treino/Teste
# ============================================================

from sklearn.model_selection import train_test_split

X = df.drop(columns=["target","risk_score","risk_level"])
y = df["target"]

X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42, stratify=y
)

print("\n===== 🔍 Divisão Treino/Teste =====")
print(f"Amostras de treino: {X_train.shape[0]} | Amostras de teste: {X_test.shape[0]}")











# ============================================================
# 4️⃣ Modelo Regressão Logística
# ============================================================

from sklearn.linear_model import LogisticRegression
from sklearn.preprocessing import StandardScaler
from sklearn.pipeline import Pipeline

modelo_log = Pipeline([
    ('scaler', StandardScaler()),
    ('modelo', LogisticRegression(max_iter=1000, solver='lbfgs'))
])

print("\n===== 🤖 Treinamento (Regressão Logística) =====")
modelo_log.fit(X_train, y_train)
print("✅ Modelo treinado.")

coef = pd.DataFrame({
    "Variável": X.columns,
    "Coeficiente": modelo_log.named_steps["modelo"].coef_[0]
}).sort_values(by="Coeficiente", ascending=False)

print("\n===== ⚙️ Importância das Variáveis =====")
print(coef.to_string(index=False, float_format="%.4f"))

top = coef.head(3)
bottom = coef.tail(3)

print("\n===== 🧠 Interpretação Clínica =====")
for _, row in top.iterrows():
    print(f"• Altos valores de '{row['Variável']}' ({colunas_legenda[row['Variável']]}) aumentam o risco.")
for _, row in bottom.iterrows():
    print(f"• Altos valores de '{row['Variável']}' ({colunas_legenda[row['Variável']]}) reduzem o risco.")











# ============================================================
# 5️⃣ Avaliação da Regressão Logística
# ============================================================

from sklearn.metrics import accuracy_score, classification_report

y_pred_log = modelo_log.predict(X_test)
acc_log = accuracy_score(y_test, y_pred_log)

print(f"\n📊 Acurácia da Regressão Logística: {acc_log*100:.2f}%")
print("\n===== Relatório =====")
print(classification_report(y_test, y_pred_log, target_names=["Sem Doença", "Com Doença"]))

# ============================================================
# 6️⃣ Modelo Random Forest (Comparativo)
# ============================================================

from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import confusion_matrix

modelo_rf = RandomForestClassifier(
    n_estimators=200,
    max_depth=6,
    random_state=42,
    n_jobs=-1
)

print("\n===== 🌲 Treinamento (Random Forest) =====")
modelo_rf.fit(X_train, y_train)
print("✅ Modelo Random Forest treinado.")

y_pred_rf = modelo_rf.predict(X_test)
acc_rf = accuracy_score(y_test, y_pred_rf)

print(f"\n📊 Acurácia do Random Forest: {acc_rf*100:.2f}%")
print("\n===== Relatório =====")
print(classification_report(y_test, y_pred_rf, target_names=["Sem Doença", "Com Doença"]))

matriz = confusion_matrix(y_test, y_pred_rf)
print("\n===== 🔍 Matriz de Confusão =====")
print(pd.DataFrame(
    matriz,
    index=["Real: Sem Doença", "Real: Com Doença"],
    columns=["Previsto: Sem Doença", "Previsto: Com Doença"]
))

importancias = pd.DataFrame({
    "Variável": X.columns,
    "Importância": modelo_rf.feature_importances_
}).sort_values(by="Importância", ascending=False)

print("\n===== ⚙️ Importância das Variáveis (Random Forest) =====")
print(importancias.to_string(index=False, float_format="%.4f"))

# ============================================================
# 7️⃣ Comparativo Final
# ============================================================

print("\n===== 🧾 Comparativo de Acurácia =====")
comparativo = pd.DataFrame({
    "Método": ["Heurística Manual", "Regressão Logística", "Random Forest"],
    "Acurácia (%)": [acuracia_heuristica*100, acc_log*100, acc_rf*100]
})
print(tabulate(comparativo, headers="keys", tablefmt="fancy_grid", showindex=False))

print("\n💬 Conclusão:")
print("• A heurística fornece uma base clínica interpretável.")
print("• A regressão logística oferece boa interpretabilidade e melhor precisão.")
print("• O Random Forest captura relações complexas, geralmente atingindo maior acurácia.")
