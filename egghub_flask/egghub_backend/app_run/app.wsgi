#! /usr/bin/python3.6

import logging
import sys
import os

# activate_env=os.path.expanduser("~/Documents/egghub_backend/egghub/bin/activate_this.py")
# exec(open(activate_env).read(), dict(__file__=activate_env))

logging.basicConfig(stream=sys.stderr)
sys.path.insert(0, '/var/www/egghub/egghub_backend/')
from app_run.app import app as application
application.secret_key = 'anything you wish'
