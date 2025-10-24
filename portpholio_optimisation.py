import yfinance as yf
import pandas as pd
import numpy as np
from datetime import datetime, timedelta
from scipy.optimize import minimize
import matplotlib.pyplot as plt

#INPUTS
tickers = input("Enter tickers(like:SPY,BND,GLD,QQQ,VTI):").split(",")
years = int(input("Enter number of years of historical data(like: 5):"))
risk_free_rate = float(input("Enter risk-free rate (like:0.02 for 2%):"))

end_date=datetime.today()
start_date=end_date-timedelta(days=years*365)

#DOWNLOAD DATA
valid_tickers=[]
close_df=pd.DataFrame()

for ticker in tickers:
    ticker=ticker.strip()
    data=yf.download(ticker, start=start_date, end=end_date, auto_adjust=False)
    if not data.empty:
        close_df[ticker]=data['Close']
        valid_tickers.append(ticker)
    else:
        print(f"Skipping {ticker} (no data found).")

if close_df.empty:
    raise ValueError("No data downloaded. Please check tickers or internet connection.")

#Replace tickers list with only valid ones
tickers=valid_tickers

#calculate returns and covariance matrix 
log_returns=np.log(close_df/close_df.shift(1)).dropna()#Converts raw prices into daily returns.
cov_matrix=log_returns.cov()*252

#functions to calculate portfolio metrics

def standard_deviation(weights, cov_matrix):
    variance=weights.T @ cov_matrix @ weights #@ used for matrix multiplication
    return np.sqrt(variance)
#function to calculate expected return
def expected_return(weights, log_returns):
    return np.sum(log_returns.mean()*weights)*252

#function to calculate sharpe ratio
def sharpe_ratio(weights, log_returns, cov_matrix, risk_free_rate):
    return (expected_return(weights, log_returns) - risk_free_rate) / standard_deviation(weights, cov_matrix)

#function to minimize (negative sharpe ratio)
def neg_sharpe_ratio(weights, log_returns, cov_matrix, risk_free_rate):
    return -sharpe_ratio(weights, log_returns, cov_matrix, risk_free_rate)

#optimization
constraints={'type':'eq','fun':lambda weights:np.sum(weights)-1}
bounds=[(0, 0.4) for _ in range(len(tickers))]#max 40% per asset
initial_weights=np.array([1/len(tickers)]*len(tickers))

optimized_results=minimize(
    neg_sharpe_ratio,
    initial_weights,
    args=(log_returns,cov_matrix,risk_free_rate),
    method='SLSQP',
    constraints=constraints,
    bounds=bounds
)

optimal_weights=optimized_results.x

#RESULTS
print("\n" + "="*60)
print("Optimal Portfolio Allocation")
print("="*60)

for ticker, weight in zip(tickers, optimal_weights):
    print(f"- {ticker:<6}: {weight*100:.2f}% of portfolio")

optimal_portfolio_return=expected_return(optimal_weights, log_returns)
optimal_portfolio_volatility=standard_deviation(optimal_weights, cov_matrix)
optimal_sharpe_ratio=sharpe_ratio(optimal_weights, log_returns, cov_matrix, risk_free_rate)

print("\n" + "="*60)
print("Portfolio Performance (Annualized Estimates)")
print("="*60)
print(f"-Expected Return  : {optimal_portfolio_return*100:.2f}%")
print(f"-Expected Volatility : {optimal_portfolio_volatility*100:.2f}%")
print(f"-Sharpe Ratio : {optimal_sharpe_ratio:.2f}")

print("\nInterpretation:")
print("1.The weights above show how much to invest in each asset.")
print("2.Expected Return is the potential yearly growth (not guaranteed).")
print("3.Volatility tells you how much your portfolio may fluctuate.")
print("4.A higher Sharpe Ratio means better risk-adjusted performance.")


#GRAPH
plt.figure(figsize=(10, 6))
plt.bar(tickers,optimal_weights,color="skyblue", edgecolor="black")
plt.xlabel('Assets')
plt.ylabel('Optimal Weights')
plt.title('Optimal Portfolio Allocation')
plt.show()