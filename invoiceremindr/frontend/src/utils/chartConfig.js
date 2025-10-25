/**
 * Chart.js configuration and theming utilities
 * Provides consistent styling across all charts with dark mode support
 */

// Color palette matching the app's design system
export const colors = {
  primary: '#6366f1',
  primaryLight: '#818cf8',
  primaryDark: '#4f46e5',
  success: '#10b981',
  successLight: '#34d399',
  successDark: '#059669',
  warning: '#f59e0b',
  warningLight: '#fbbf24',
  warningDark: '#d97706',
  danger: '#ef4444',
  dangerLight: '#f87171',
  dangerDark: '#dc2626',
  info: '#3b82f6',
  infoLight: '#60a5fa',
  infoDark: '#2563eb',
  secondary: '#8b5cf6',
  secondaryLight: '#a78bfa',
  secondaryDark: '#7c3aed',
  
  // Neutral colors for light mode
  neutral50: '#fafafa',
  neutral100: '#f5f5f5',
  neutral200: '#e5e5e5',
  neutral300: '#d4d4d4',
  neutral400: '#a3a3a3',
  neutral500: '#737373',
  neutral600: '#525252',
  neutral700: '#404040',
  neutral800: '#262626',
  neutral900: '#171717',
  
  // Dark mode colors
  dark700: '#1f2937',
  dark800: '#111827',
  dark900: '#0f172a',
}

// Get colors based on theme
export const getThemeColors = (isDark = false) => ({
  text: isDark ? '#f9fafb' : '#171717',
  textSecondary: isDark ? '#d1d5db' : '#525252',
  border: isDark ? '#374151' : '#e5e5e5',
  grid: isDark ? '#374151' : '#e5e5e5',
  background: isDark ? '#1f2937' : '#ffffff',
  tooltipBackground: isDark ? '#374151' : '#ffffff',
  tooltipBorder: isDark ? '#4b5563' : '#d4d4d4',
})

// Default chart options
export const getDefaultOptions = (isDark = false) => {
  const themeColors = getThemeColors(isDark)
  
  return {
    responsive: true,
    maintainAspectRatio: false,
    interaction: {
      mode: 'index',
      intersect: false,
    },
    plugins: {
      legend: {
        display: true,
        position: 'bottom',
        labels: {
          color: themeColors.text,
          font: {
            family: "'Inter', sans-serif",
            size: 12,
          },
          padding: 16,
          usePointStyle: true,
          pointStyle: 'circle',
        },
      },
      tooltip: {
        backgroundColor: themeColors.tooltipBackground,
        titleColor: themeColors.text,
        bodyColor: themeColors.textSecondary,
        borderColor: themeColors.tooltipBorder,
        borderWidth: 1,
        padding: 12,
        boxPadding: 6,
        usePointStyle: true,
        font: {
          family: "'Inter', sans-serif",
        },
        callbacks: {
          // Format currency values in tooltips
          label: function(context) {
            let label = context.dataset.label || ''
            if (label) {
              label += ': '
            }
            if (context.parsed.y !== null) {
              if (context.dataset.isCurrency) {
                label += new Intl.NumberFormat('en-US', {
                  style: 'currency',
                  currency: 'EUR'
                }).format(context.parsed.y)
              } else if (context.dataset.isPercentage) {
                label += context.parsed.y + '%'
              } else {
                label += context.parsed.y
              }
            }
            return label
          }
        }
      },
    },
    scales: {
      x: {
        grid: {
          color: themeColors.grid,
          drawBorder: false,
        },
        ticks: {
          color: themeColors.textSecondary,
          font: {
            family: "'Inter', sans-serif",
            size: 11,
          },
        },
      },
      y: {
        grid: {
          color: themeColors.grid,
          drawBorder: false,
        },
        ticks: {
          color: themeColors.textSecondary,
          font: {
            family: "'Inter', sans-serif",
            size: 11,
          },
        },
      },
    },
    animation: {
      duration: 750,
      easing: 'easeInOutQuart',
    },
  }
}

// Donut/Pie chart specific options
export const getDonutOptions = (isDark = false) => {
  const themeColors = getThemeColors(isDark)
  
  return {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '70%',
    plugins: {
      legend: {
        display: true,
        position: 'right',
        labels: {
          color: themeColors.text,
          font: {
            family: "'Inter', sans-serif",
            size: 12,
          },
          padding: 12,
          usePointStyle: true,
          pointStyle: 'circle',
        },
      },
      tooltip: {
        backgroundColor: themeColors.tooltipBackground,
        titleColor: themeColors.text,
        bodyColor: themeColors.textSecondary,
        borderColor: themeColors.tooltipBorder,
        borderWidth: 1,
        padding: 12,
        usePointStyle: true,
        callbacks: {
          label: function(context) {
            const label = context.label || ''
            const value = context.parsed || 0
            const total = context.dataset.data.reduce((a, b) => a + b, 0)
            const percentage = ((value / total) * 100).toFixed(1)
            return `${label}: ${value} (${percentage}%)`
          }
        }
      },
    },
    animation: {
      animateRotate: true,
      animateScale: true,
      duration: 1000,
    },
  }
}

// Line chart specific options
export const getLineOptions = (isDark = false, isCurrency = true) => {
  const baseOptions = getDefaultOptions(isDark)
  
  return {
    ...baseOptions,
    elements: {
      line: {
        tension: 0.4,
        borderWidth: 2,
      },
      point: {
        radius: 3,
        hoverRadius: 5,
        borderWidth: 2,
        hoverBorderWidth: 2,
      },
    },
    scales: {
      ...baseOptions.scales,
      y: {
        ...baseOptions.scales.y,
        beginAtZero: true,
        ticks: {
          ...baseOptions.scales.y.ticks,
          callback: function(value) {
            if (isCurrency) {
              return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'EUR',
                minimumFractionDigits: 0,
              }).format(value)
            }
            return value
          }
        }
      }
    }
  }
}

// Bar chart specific options
export const getBarOptions = (isDark = false, horizontal = false, stacked = false) => {
  const baseOptions = getDefaultOptions(isDark)
  
  return {
    ...baseOptions,
    indexAxis: horizontal ? 'y' : 'x',
    scales: {
      x: {
        ...baseOptions.scales.x,
        stacked: stacked,
        beginAtZero: true,
      },
      y: {
        ...baseOptions.scales.y,
        stacked: stacked,
        beginAtZero: true,
      },
    },
    plugins: {
      ...baseOptions.plugins,
      legend: {
        ...baseOptions.plugins.legend,
        display: stacked,
      },
    },
  }
}

// Status color mapping
export const statusColors = {
  paid: colors.success,
  pending: colors.info,
  overdue: colors.danger,
  draft: colors.neutral400,
}

// Aging report colors (different shades for urgency)
export const agingColors = {
  '0-7': colors.warningLight,
  '8-30': colors.warning,
  '31-60': colors.warningDark,
  '60+': colors.danger,
}

// Generate gradient for payment velocity
export const createVelocityGradient = (ctx, chartArea, values) => {
  const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top)
  gradient.addColorStop(0, colors.danger)
  gradient.addColorStop(0.5, colors.warning)
  gradient.addColorStop(1, colors.success)
  return gradient
}

