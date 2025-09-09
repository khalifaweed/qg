import React from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';

function Layout({ children }) {
  const location = useLocation();
  const navigate = useNavigate();
  const { user, logout } = useAuth();

  const handleLogout = async () => {
    await logout();
    navigate('/login');
  };

  const menuItems = [
    { path: '/', label: 'Dashboard', icon: '📊' },
    { path: '/sites', label: 'Sites', icon: '🌐' },
    { path: '/leads', label: 'Leads', icon: '👥' },
    { path: '/tasks', label: 'Tarefas', icon: '✅' },
    { path: '/financial', label: 'Financeiro', icon: '💰' },
    { path: '/backlinks', label: 'Backlinks', icon: '🔗' },
    { path: '/seo', label: 'SEO', icon: '🔍' },
    { path: '/automation', label: 'Automação', icon: '⚡' },
    { path: '/settings', label: 'Configurações', icon: '⚙️' }
  ];

  return (
    <div className="layout">
      <aside className="sidebar">
        <div className="sidebar-header">
          <h2>Company Hub</h2>
        </div>
        
        <nav className="sidebar-nav">
          {menuItems.map((item) => (
            <Link
              key={item.path}
              to={item.path}
              className={`nav-item ${location.pathname === item.path ? 'active' : ''}`}
            >
              <span className="nav-icon">{item.icon}</span>
              <span className="nav-label">{item.label}</span>
            </Link>
          ))}
        </nav>
        
        <div className="sidebar-footer">
          <div className="user-info">
            <span className="user-name">{user?.username}</span>
            <span className="user-role">{user?.role}</span>
          </div>
          <button className="logout-btn" onClick={handleLogout}>
            Sair
          </button>
        </div>
      </aside>
      
      <main className="main-content">
        <header className="main-header">
          <div className="header-content">
            <h1>Company Hub</h1>
            <div className="header-actions">
              <span>Bem-vindo, {user?.username}!</span>
            </div>
          </div>
        </header>
        
        <div className="content">
          {children}
        </div>
      </main>
    </div>
  );
}

export default Layout;