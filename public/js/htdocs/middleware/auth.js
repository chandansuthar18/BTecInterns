const jwt = require('jsonwebtoken');
require('dotenv').config({ path: './config.env' });

const auth = (req, res, next) => {
  try {
    const token = req.header('Authorization')?.replace('Bearer ', '');
    
    if (!token) {
      return res.status(401).json({ 
        success: false, 
        message: 'Access denied. No token provided.' 
      });
    }

    const decoded = jwt.verify(token, process.env.JWT_SECRET);
    req.user = decoded;
    next();
  } catch (error) {
    res.status(401).json({ 
      success: false, 
      message: 'Invalid token.' 
    });
  }
};

const authStudent = (req, res, next) => {
  auth(req, res, () => {
    if (req.user.userType !== 'student') {
      return res.status(403).json({ 
        success: false, 
        message: 'Access denied. Student access required.' 
      });
    }
    next();
  });
};

const authCompany = (req, res, next) => {
  auth(req, res, () => {
    if (req.user.userType !== 'company') {
      return res.status(403).json({ 
        success: false, 
        message: 'Access denied. Company access required.' 
      });
    }
    next();
  });
};

const authAdmin = (req, res, next) => {
  auth(req, res, () => {
    if (req.user.userType !== 'admin') {
      return res.status(403).json({ 
        success: false, 
        message: 'Access denied. Admin access required.' 
      });
    }
    next();
  });
};

module.exports = {
  auth,
  authStudent,
  authCompany,
  authAdmin
}; 