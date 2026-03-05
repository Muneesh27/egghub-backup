import os

basedir = os.path.abspath(os.path.dirname(__file__))

class Config(object):
    password='Venolin@hacked'
    SECRET_KEY = os.environ.get('SECRET_KEY') or 'you-will-never-guess'
    #SQLALCHEMY_DATABASE_URI = 'mysql://root:Root*2019@localhost/egghub_search'
    SQLALCHEMY_DATABASE_URI = 'mysql://root:Venolin@hacked@localhost/egghub_database'
    SQLALCHEMY_TRACK_MODIFICATIONS = False
